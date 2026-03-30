<?php

namespace App\Http\Controllers;

use App\Models\BansosProgram;
use App\Models\BansosPenerima;
use App\Models\Warga;
use App\Models\Rt;
use App\Services\AktivitasService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class BansosController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('manage-bansos');

        $query = BansosProgram::withCount(['penerima', 'penerimaDisalurkan'])
            ->latest();

        if ($status = $request->status) {
            $query->where('status', $status);
        }

        if ($tipe = $request->tipe) {
            $query->where('tipe', $tipe);
        }

        $stats = BansosProgram::selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN status = 'aktif' THEN 1 ELSE 0 END) as aktif,
            SUM(CASE WHEN status = 'selesai' THEN 1 ELSE 0 END) as selesai
        ")->first();

        $totalPenerima    = 0; // BansosPenerima::count(); // Will fix when BansosPenerima model is ready
        $totalDisalurkan  = 0;

        $programs = $query->paginate(10)->withQueryString();

        return view('pages.bansos.index', compact('programs', 'stats', 'totalPenerima', 'totalDisalurkan'));
    }

    public function create(): View
    {
        $this->authorize('manage-bansos');
        return view('pages.bansos.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('manage-bansos');

        $data = $request->validate([
            'nama'              => ['required', 'string', 'max:150'],
            'tipe'              => ['required', 'in:sembako,tunai,lainnya'],
            'deskripsi'         => ['nullable', 'string', 'max:1000'],
            'sumber_dana'       => ['nullable', 'string', 'max:100'],
            'tanggal_mulai'     => ['required', 'date'],
            'tanggal_selesai'   => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'target_penerima'   => ['nullable', 'integer', 'min:0'],
            'nilai_per_penerima'=> ['nullable', 'numeric', 'min:0'],
        ]);

        $data['rw_id']      = auth()->user()->rw_id;
        $data['dibuat_oleh'] = auth()->id();
        $data['status']      = 'disiapkan';

        $program = BansosProgram::create($data);

        AktivitasService::log(
            'bansos.buat',
            "Program bansos dibuat: <b>{$program->nama}</b>",
            subject: $program
        );

        return redirect()
            ->route('bansos.show', $program)
            ->with('success', "Program {$program->nama} berhasil dibuat.");
    }

    public function edit(BansosProgram $banso): View
    {
        $this->authorize('manage-bansos');
        return view('pages.bansos.edit', compact('banso'));
    }

    public function show(BansosProgram $banso, Request $request): View
    {
        $this->authorize('manage-bansos');

        $banso->load('dibuatOleh');

        $penerimaQuery = $banso->penerima()
            ->with('rt')
            ->latest('bansos_penerima.created_at');

        if ($q = $request->q) {
            $penerimaQuery->where(function($b) use ($q) {
                $b->where('nama_lengkap', 'like', "%{$q}%")
                  ->orWhere('nik', 'like', "%{$q}%");
            });
        }

        if ($request->filled('disalurkan')) {
            $penerimaQuery->where('is_disalurkan', $request->disalurkan);
        }

        if ($rt = $request->rt_id) {
            $penerimaQuery->where('rt_id', $rt);
        }

        $penerima = $penerimaQuery->paginate(20)->withQueryString();

        $stats = [
            'total'      => $banso->penerima()->count(),
            'disalurkan' => $banso->penerima()->where('is_disalurkan', true)->count(),
            'belum'      => $banso->penerima()->where('is_disalurkan', false)->count(),
            'persen'     => $banso->penerima()->count() > 0
                ? round($banso->penerima()->where('is_disalurkan', true)->count() / $banso->penerima()->count() * 100)
                : 0,
        ];

        $rts = Rt::where('rw_id', auth()->user()->rw_id)->orderBy('nomor')->get();

        return view('pages.bansos.show', compact('banso', 'penerima', 'stats', 'rts'));
    }

    public function tambahPenerima(Request $request, BansosProgram $banso): RedirectResponse
    {
        $this->authorize('manage-bansos');

        $request->validate([
            'warga_ids'   => ['required', 'array', 'min:1'],
            'warga_ids.*' => ['exists:warga,id'],
        ]);

        $ditambah  = 0;
        $duplikat  = 0;

        DB::transaction(function () use ($request, $banso, &$ditambah, &$duplikat) {
            foreach ($request->warga_ids as $wargaId) {
                $exists = $banso->penerima()->where('warga_id', $wargaId)->exists();
                if ($exists) {
                    $duplikat++;
                    continue;
                }
                $banso->penerima()->attach($wargaId);
                $ditambah++;
            }
        });

        AktivitasService::log(
            'bansos.tambah_penerima',
            "<b>{$ditambah}</b> penerima ditambahkan ke program <b>{$banso->nama}</b>"
        );

        $pesan = "{$ditambah} penerima berhasil ditambahkan.";
        if ($duplikat > 0) $pesan .= " {$duplikat} sudah terdaftar sebelumnya.";

        return back()->with('success', $pesan);
    }

    public function hapusPenerima(BansosProgram $banso, Warga $warga): RedirectResponse
    {
        $this->authorize('manage-bansos');
        $banso->penerima()->detach($warga->id);
        return back()->with('success', "{$warga->nama_lengkap} dihapus dari daftar penerima.");
    }

    public function salurkan(Request $request, BansosProgram $banso): RedirectResponse
    {
        $this->authorize('manage-bansos');

        $request->validate([
            'warga_ids'   => ['nullable', 'array'],
            'warga_ids.*' => ['exists:warga,id'],
            'salurkan_semua' => ['boolean'],
            'catatan'     => ['nullable', 'string', 'max:255'],
        ]);

        $jumlah = 0;

        DB::transaction(function () use ($request, $banso, &$jumlah) {
            if ($request->boolean('salurkan_semua')) {
                $jumlah = $banso->penerima()
                    ->wherePivot('is_disalurkan', false)
                    ->updateExistingPivot($banso->penerima()->pluck('warga_id'), [
                        'is_disalurkan'   => true,
                        'disalurkan_at'   => now(),
                        'disalurkan_oleh' => auth()->id(),
                        'catatan'         => $request->catatan,
                    ]);
            } else {
                foreach ($request->warga_ids ?? [] as $wargaId) {
                    $banso->penerima()->updateExistingPivot($wargaId, [
                        'is_disalurkan'   => true,
                        'disalurkan_at'   => now(),
                        'disalurkan_oleh' => auth()->id(),
                        'catatan'         => $request->catatan,
                    ]);
                    $jumlah++;
                }
            }
        });

        $belumDisalurkan = $banso->penerima()->wherePivot('is_disalurkan', false)->count();
        if ($belumDisalurkan === 0) {
            $banso->update(['status' => 'disalurkan']);
        }

        AktivitasService::log(
            'bansos.salurkan',
            "<b>{$jumlah}</b> penerima program <b>{$banso->nama}</b> berhasil disalurkan"
        );

        return back()->with('success', "{$jumlah} penerima berhasil ditandai menerima bantuan.");
    }

    public function update(Request $request, BansosProgram $banso): RedirectResponse
    {
        $this->authorize('manage-bansos');

        $data = $request->validate([
            'nama'              => ['sometimes', 'string', 'max:150'],
            'status'            => ['sometimes', 'in:disiapkan,aktif,disalurkan,selesai'],
            'deskripsi'         => ['nullable', 'string', 'max:1000'],
            'tanggal_mulai'     => ['sometimes', 'date'],
            'tanggal_selesai'   => ['sometimes', 'date'],
            'target_penerima'   => ['nullable', 'integer', 'min:0'],
            'nilai_per_penerima'=> ['nullable', 'numeric', 'min:0'],
        ]);

        $banso->update($data);
        AktivitasService::log('bansos.update', "Program bansos diperbarui: <b>{$banso->nama}</b>");

        return back()->with('success', 'Program berhasil diperbarui.');
    }

    public function export(BansosProgram $banso)
    {
        $this->authorize('manage-bansos');
        $filename = 'penerima-' . Str::slug($banso->nama) . '-' . date('Ymd') . '.xlsx';
        return Excel::download(new \App\Exports\BansosPenerimaExport($banso), $filename);
    }

    public function wargaEligible(Request $request, BansosProgram $banso): JsonResponse
    {
        $sudahIds = $banso->penerima()->pluck('warga_id');

        $warga = Warga::whereNotIn('id', $sudahIds)
            ->when($request->q, fn($b) =>
                $b->where('nama_lengkap', 'like', "%{$request->q}%")
                  ->orWhere('nik', 'like', "%{$request->q}%")
            )
            ->select('id', 'nama_lengkap', 'nik', 'rt_id')
            ->with('rt:id,nomor')
            ->limit(15)
            ->get()
            ->map(fn($w) => [
                'id'   => $w->id,
                'text' => "{$w->nama_lengkap}",
                'nik'  => $w->nik,
                'rt'   => "RT {$w->rt?->nomor}",
            ]);

        return response()->json($warga);
    }

    public function destroy(BansosProgram $banso): RedirectResponse
    {
        $this->authorize('manage-bansos');
        $banso->delete();
        AktivitasService::log('bansos.hapus', "Program bansos dihapus: <b>{$banso->nama}</b>");
        return redirect()->route('bansos.index')->with('success', 'Program dihapus.');
    }
}
