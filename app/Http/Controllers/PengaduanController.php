<?php

namespace App\Http\Controllers;

use App\Http\Requests\PengaduanRequest;
use App\Http\Requests\TanggapanRequest;
use App\Models\Pengaduan;
use App\Models\PengaduanTanggapan;
use App\Services\AktivitasService;
use App\Services\MediaService;
use App\Notifications\PengaduanNotification;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PengaduanController extends Controller
{
    public function __construct(private MediaService $media) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Pengaduan::class);

        $query = Pengaduan::with(['warga.rt', 'tanggapan'])
            ->latest();

        if (auth()->user()->hasRole('warga')) {
            $query->where('warga_id', auth()->user()->warga?->id);
        }

        if ($q = $request->q) {
            $query->where(function ($b) use ($q) {
                $b->where('judul', 'like', "%{$q}%")
                  ->orWhere('deskripsi', 'like', "%{$q}%")
                  ->orWhereHas('warga', fn($w) => $w->where('nama_lengkap', 'like', "%{$q}%"));
            });
        }

        if ($kat = $request->kategori) {
            $query->where('kategori', $kat);
        }

        if ($status = $request->status) {
            $query->where('status', $status);
        }

        if ($tipe = $request->tipe) {
            $query->where('tipe', $tipe);
        }

        $stats = Pengaduan::selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN status = 'baru' THEN 1 ELSE 0 END) as baru,
            SUM(CASE WHEN status = 'ditindaklanjuti' THEN 1 ELSE 0 END) as proses,
            SUM(CASE WHEN status = 'selesai' THEN 1 ELSE 0 END) as selesai,
            SUM(CASE WHEN tipe = 'aspirasi' THEN 1 ELSE 0 END) as aspirasi
        ")->first();

        $pengaduan = $query->paginate(12)->withQueryString();

        return view('pages.pengaduan.index', compact('pengaduan', 'stats'));
    }

    public function create(): View
    {
        $this->authorize('create', Pengaduan::class);
        $warga = auth()->user()->warga;
        return view('pages.pengaduan.create', compact('warga'));
    }

    public function store(PengaduanRequest $request): RedirectResponse
    {
        $this->authorize('create', Pengaduan::class);

        DB::beginTransaction();
        try {
            $wargaId = $request->warga_id ?? auth()->user()->warga?->id;

            $lampiranPaths = [];
            if ($request->hasFile('lampiran')) {
                foreach ($request->file('lampiran') as $file) {
                    $lampiranPaths[] = $this->media->uploadLampiran($file, 'pengaduan');
                }
            }

            $pengaduan = Pengaduan::create([
                'rw_id'      => auth()->user()->rw_id,
                'warga_id'   => $wargaId,
                'tipe'       => $request->tipe,
                'kategori'   => $request->kategori,
                'judul'      => $request->judul,
                'deskripsi'  => $request->deskripsi,
                'lokasi'     => $request->lokasi,
                'lampiran'   => $lampiranPaths,
                'is_anonim'  => $request->boolean('is_anonim'),
                'status'     => 'baru',
            ]);

            DB::commit();

            AktivitasService::log(
                'pengaduan.baru',
                "Pengaduan baru: <b>{$pengaduan->judul}</b>",
                color: 'var(--prim-amber-600)',
                subject: $pengaduan
            );

            $this->notifikasiPengurus($pengaduan, 'pengaduan_baru');

            return redirect()
                ->route('pengaduan.show', $pengaduan)
                ->with('success', 'Pengaduan berhasil dikirim. Pengurus akan segera menindaklanjuti.');

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal mengirim pengaduan: ' . $e->getMessage())->withInput();
        }
    }

    public function show(Pengaduan $pengaduan): View
    {
        $this->authorize('view', $pengaduan);

        $pengaduan->load([
            'warga.rt',
            'ditanganiOleh',
            'tanggapan' => fn($q) => $q->with('user')->oldest(),
        ]);

        $viewKey = "pengaduan_viewed_{$pengaduan->id}";
        if (!session($viewKey)) {
            $pengaduan->increment('views_count');
            session([$viewKey => true]);
        }

        return view('pages.pengaduan.show', compact('pengaduan'));
    }

    public function formTanggapi(Pengaduan $pengaduan): RedirectResponse
    {
        return redirect()->route('pengaduan.show', $pengaduan)->with('focus_reply', true);
    }

    public function tanggapi(TanggapanRequest $request, Pengaduan $pengaduan): RedirectResponse
    {
        $this->authorize('reply', $pengaduan);

        DB::beginTransaction();
        try {
            $isOfficial = auth()->user()->isPengurusRw();

            $lampiranPaths = [];
            if ($request->hasFile('lampiran')) {
                foreach ($request->file('lampiran') as $file) {
                    $lampiranPaths[] = $this->media->uploadLampiran($file, 'tanggapan');
                }
            }

            $tanggapan = PengaduanTanggapan::create([
                'pengaduan_id' => $pengaduan->id,
                'user_id'      => auth()->id(),
                'isi'          => $request->isi,
                'is_official'  => $isOfficial,
                'lampiran'     => $lampiranPaths ?: null,
                'ubah_status'  => $isOfficial ? $request->ubah_status : null,
            ]);

            if ($isOfficial && $request->ubah_status) {
                $statusLama = $pengaduan->status;
                $pengaduan->update([
                    'status'          => $request->ubah_status,
                    'ditangani_oleh'  => auth()->id(),
                    'selesai_at'      => $request->ubah_status === 'selesai' ? now() : null,
                ]);

                AktivitasService::log(
                    "pengaduan.status_{$request->ubah_status}",
                    "Status pengaduan <b>{$pengaduan->judul}</b> diubah dari <b>{$statusLama}</b> ke <b>{$request->ubah_status}</b>",
                    subject: $pengaduan
                );
            }

            DB::commit();

            if ($isOfficial && $pengaduan->warga?->user) {
                $pengaduan->warga->user->notify(
                    new PengaduanNotification($pengaduan, 'tanggapan_baru', $tanggapan)
                );
            }

            return redirect()
                ->route('pengaduan.show', $pengaduan)
                ->with('success', 'Tanggapan berhasil dikirim.')
                ->withFragment('tanggapan-' . $tanggapan->id);

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyimpan tanggapan.')->withInput();
        }
    }

    public function selesai(Request $request, Pengaduan $pengaduan): RedirectResponse
    {
        $this->authorize('updateStatus', $pengaduan);

        $request->validate([
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $pengaduan->update([
            'status'         => 'selesai',
            'selesai_at'     => now(),
            'ditangani_oleh' => auth()->id(),
        ]);

        if ($request->catatan) {
            PengaduanTanggapan::create([
                'pengaduan_id' => $pengaduan->id,
                'user_id'      => auth()->id(),
                'isi'          => $request->catatan,
                'is_official'  => true,
                'ubah_status'  => 'selesai',
            ]);
        }

        AktivitasService::log('pengaduan.selesai', "Pengaduan <b>{$pengaduan->judul}</b> ditandai selesai", subject: $pengaduan);
        $this->notifikasiPemohon($pengaduan, 'selesai');

        return back()->with('success', 'Pengaduan ditandai selesai.');
    }

    public function like(Pengaduan $pengaduan): JsonResponse
    {
        $key     = "pengaduan_liked_{$pengaduan->id}_" . auth()->id();
        $liked   = session($key, false);

        if ($liked) {
            $pengaduan->decrement('likes_count');
            session([$key => false]);
            $action = 'unliked';
        } else {
            $pengaduan->increment('likes_count');
            session([$key => true]);
            $action = 'liked';
        }

        return response()->json([
            'action' => $action,
            'count'  => $pengaduan->fresh()->likes_count,
        ]);
    }

    public function destroy(Pengaduan $pengaduan): RedirectResponse
    {
        $this->authorize('delete', $pengaduan);

        if ($pengaduan->status !== 'baru') {
            return back()->with('error', 'Pengaduan yang sudah diproses tidak dapat dihapus.');
        }

        foreach ($pengaduan->lampiran ?? [] as $path) {
            Storage::disk('private')->delete($path);
        }

        $pengaduan->delete();
        AktivitasService::log('pengaduan.hapus', "Pengaduan dihapus: <b>{$pengaduan->judul}</b>");

        return redirect()->route('pengaduan.index')->with('success', 'Pengaduan berhasil dihapus.');
    }

    private function notifikasiPengurus(Pengaduan $pengaduan, string $event): void
    {
        \App\Models\User::where('rw_id', $pengaduan->rw_id)
            ->whereIn('role', ['ketua_rw', 'sekretaris'])
            ->get()
            ->each(fn($u) => $u->notify(new PengaduanNotification($pengaduan, $event)));
    }

    private function notifikasiPemohon(Pengaduan $pengaduan, string $event): void
    {
        if ($pengaduan->warga?->user && !$pengaduan->is_anonim) {
            $pengaduan->warga->user->notify(new PengaduanNotification($pengaduan, $event));
        }
    }
}
