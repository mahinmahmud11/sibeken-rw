<?php

namespace App\Http\Controllers;

use App\Http\Requests\SuratRequest;
use App\Models\Surat;
use App\Models\Warga;
use App\Models\Rt;
use App\Services\AktivitasService;
use App\Services\SuratPdfService;
use App\Services\NomorSuratService;
use App\Notifications\SuratStatusNotification;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SuratController extends Controller
{
    public function __construct(
        private SuratPdfService    $pdfService,
        private NomorSuratService  $nomorService,
    ) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Surat::class);

        $query = Surat::with(['warga.rt'])
            ->latest('created_at');

        if ($q = $request->q) {
            $query->where(function($b) use ($q){
                $b->whereHas('warga', fn($subs) =>
                    $subs->where('nama_lengkap', 'like', "%{$q}%")
                         ->orWhere('nik', 'like', "%{$q}%")
                )->orWhere('nomor_surat', 'like', "%{$q}%");
            });
        }

        if ($jenis = $request->jenis_surat) {
            $query->where('jenis_surat', $jenis);
        }

        if ($status = $request->status) {
            $query->where('status', $status);
        }

        if ($rt = $request->rt_id) {
            $query->whereHas('warga', fn($b) => $b->where('rt_id', $rt));
        }

        if (auth()->user()->hasRole('warga')) {
            $query->whereHas('warga', fn($b) =>
                $b->where('user_id', auth()->id())
            );
        }

        $stats = [
            'total'     => Surat::count(),
            'menunggu'  => Surat::where('status', 'menunggu')->count(),
            'diproses'  => Surat::whereIn('status', ['diproses'])->count(),
            'selesai'   => Surat::where('status', 'selesai')->count(),
            'ditolak'   => Surat::where('status', 'ditolak')->count(),
        ];

        $surat = $query->paginate(15)->withQueryString();
        $rts   = Rt::where('rw_id', auth()->user()->rw_id)->orderBy('nomor')->get();

        return view('pages.surat.index', compact('surat', 'stats', 'rts'));
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Surat::class);
        $warga = auth()->user()->hasRole('warga') ? auth()->user()->warga : null;

        if ($wargaId = $request->warga_id) {
            $warga = Warga::findOrFail($wargaId);
        }

        $jenisList = Surat::JENIS_LIST;
        return view('pages.surat.create', compact('warga', 'jenisList'));
    }

    public function store(SuratRequest $request): RedirectResponse
    {
        $this->authorize('create', Surat::class);

        DB::beginTransaction();
        try {
            $wargaId = $request->warga_id ?? auth()->user()->warga?->id;
            $warga   = Warga::findOrFail($wargaId);

            $surat = Surat::create([
                'rw_id'            => auth()->user()->rw_id,
                'rt_id'            => $warga->rt_id,
                'warga_id'         => $warga->id,
                'dibuat_oleh'      => auth()->id(),
                'jenis_surat'      => $request->jenis_surat,
                'perihal'          => $request->perihal,
                'keperluan'        => $request->keperluan,
                'data_tambahan'    => $request->data_tambahan ?? [],
                'catatan_pemohon'  => $request->catatan_pemohon,
                'status'           => 'menunggu',
            ]);

            DB::commit();

            AktivitasService::log(
                'surat.ajukan',
                "Surat <b>{$surat->jenis_surat_label}</b> diajukan oleh <b>{$warga->nama_lengkap}</b>",
                subject: $surat
            );

            $this->notifikasiPengurus($surat, 'pengajuan_baru');

            return redirect()
                ->route('surat.show', $surat)
                ->with('success', 'Surat berhasil diajukan. Pengurus akan segera memproses permohonan Anda.');

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal mengajukan surat: ' . $e->getMessage())->withInput();
        }
    }

    public function show(Surat $surat): View
    {
        $this->authorize('view', $surat);
        $surat->load(['warga.rt', 'dibuatOleh', 'disetujuiKetuaRt', 'disetujuiKetuaRw']);
        return view('pages.surat.show', compact('surat'));
    }

    public function setujui(Request $request, Surat $surat): RedirectResponse
    {
        $this->authorize('approve', $surat);

        $request->validate([
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        DB::beginTransaction();
        try {
            $user  = auth()->user();
            $field = $user->hasRole('ketua_rt') ? 'ketua_rt' : 'ketua_rw';

            if ($field === 'ketua_rt') {
                $surat->update([
                    'status'                => 'diproses',
                    'disetujui_ketua_rt'    => $user->id,
                    'disetujui_rt_at'       => now(),
                ]);
                $pesanLog = "disetujui oleh Ketua RT {$user->rt?->nomor}";
            } else {
                $nomorSurat = $this->nomorService->generate($surat);

                $surat->update([
                    'status'                => 'disetujui',
                    'disetujui_ketua_rw'    => $user->id,
                    'disetujui_rw_at'       => now(),
                    'nomor_surat'           => $nomorSurat,
                ]);
                $pesanLog = "disetujui oleh Ketua RW";
                $this->pdfService->generate($surat);
            }

            DB::commit();

            AktivitasService::log(
                "surat.{$field}_setujui",
                "Surat <b>{$surat->jenis_surat_label}</b> untuk <b>{$surat->warga->nama_lengkap}</b> {$pesanLog}",
                subject: $surat
            );

            $this->notifikasiPemohon($surat, 'disetujui');
            return back()->with('success', 'Surat berhasil disetujui.');

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyetujui: ' . $e->getMessage());
        }
    }

    public function tolak(Request $request, Surat $surat): RedirectResponse
    {
        $this->authorize('approve', $surat);

        $request->validate([
            'catatan_penolakan' => ['required', 'string', 'min:10', 'max:500'],
        ]);

        $surat->update([
            'status'             => 'ditolak',
            'catatan_penolakan'  => $request->catatan_penolakan,
        ]);

        AktivitasService::log(
            'surat.tolak',
            "Surat <b>{$surat->jenis_surat_label}</b> ditolak: {$request->catatan_penolakan}",
            subject: $surat
        );

        $this->notifikasiPemohon($surat, 'ditolak');
        return back()->with('success', 'Surat ditolak dan pemohon diberitahu.');
    }

    public function ttd(Request $request, Surat $surat): RedirectResponse
    {
        $this->authorize('approve', $surat);

        $request->validate([
            'ttd_data' => ['required', 'string'],
            'role'     => ['required', 'in:ketua_rt,ketua_rw'],
        ]);

        $base64  = preg_replace('/^data:image\/png;base64,/', '', $request->ttd_data);
        $decoded = base64_decode($base64);
        $path    = "surat/ttd/{$surat->id}_{$request->role}_" . time() . ".png";

        Storage::disk('private')->put($path, $decoded);

        $field = $request->role === 'ketua_rt' ? 'ttd_ketua_rt_path' : 'ttd_ketua_rw_path';
        $surat->update([$field => $path, 'ttd_at' => now()]);

        if ($surat->ttd_ketua_rt_path && $surat->ttd_ketua_rw_path) {
            $this->pdfService->generate($surat, withSignatures: true);
            $surat->update(['status' => 'selesai']);
            AktivitasService::log('surat.selesai', "Surat <b>{$surat->jenis_surat_label}</b> selesai dengan TTD digital", subject: $surat);
        }

        return back()->with('success', 'Tanda tangan berhasil disimpan.');
    }

    public function cetak(Surat $surat)
    {
        $this->authorize('view', $surat);

        if (!in_array($surat->status, ['disetujui', 'selesai'])) {
            return back()->with('error', 'Surat belum dapat dicetak karena belum disetujui.');
        }

        if (!$surat->pdf_path || !Storage::disk('private')->exists($surat->pdf_path)) {
            $this->pdfService->generate($surat);
            $surat->refresh();
        }

        $surat->increment('download_count');

        return Storage::disk('private')->download(
            $surat->pdf_path,
            "Surat_{$surat->jenis_surat}_{$surat->warga->nama_lengkap}_{$surat->nomor_surat}.pdf"
        );
    }

    public function destroy(Surat $surat): RedirectResponse
    {
        $this->authorize('delete', $surat);

        if ($surat->status !== 'menunggu') {
            return back()->with('error', 'Hanya surat yang masih menunggu yang dapat dibatalkan.');
        }

        $surat->delete();
        AktivitasService::log('surat.batalkan', "Surat <b>{$surat->jenis_surat_label}</b> dibatalkan oleh pemohon");

        return redirect()->route('surat.index')->with('success', 'Pengajuan surat dibatalkan.');
    }

    private function notifikasiPengurus(Surat $surat, string $event): void
    {
        $users = \App\Models\User::where('rw_id', $surat->rw_id)
            ->whereIn('role', ['ketua_rw', 'sekretaris', 'ketua_rt'])
            ->where(fn($q) =>
                $q->whereNull('rt_id')
                  ->orWhere('rt_id', $surat->rt_id)
            )
            ->get();

        foreach ($users as $user) {
            $user->notify(new SuratStatusNotification($surat, $event));
        }
    }

    private function notifikasiPemohon(Surat $surat, string $event): void
    {
        if ($surat->warga?->user) {
            $surat->warga->user->notify(new SuratStatusNotification($surat, $event));
        }
    }
}
