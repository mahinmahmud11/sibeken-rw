<?php

namespace App\Http\Controllers;

use App\Http\Requests\WargaRequest;
use App\Models\Rt;
use App\Models\Warga;
use App\Services\AktivitasService;
use App\Services\WargaImportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class WargaController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Warga::class);

        $query = Warga::with(['rt'])
            ->orderBy('nama_lengkap');

        if ($q = $request->q) {
            $query->where(function ($b) use ($q) {
                $b->where('nama_lengkap', 'like', "%{$q}%")
                  ->orWhere('nik', 'like', "%{$q}%")
                  ->orWhere('no_kk', 'like', "%{$q}%");
            });
        }

        if ($rt = $request->rt_id) {
            $query->where('rt_id', $rt);
        }

        if ($status = $request->status_verifikasi) {
            $query->where('status_verifikasi', $status);
        }

        if ($request->filled('kepala_only')) {
            $query->where('is_kepala_keluarga', true);
        }

        $stats = [
            'total'          => Warga::count(),
            'terverifikasi'  => Warga::where('status_verifikasi', 'terverifikasi')->count(),
            'belum'          => Warga::where('status_verifikasi', 'belum')->count(),
            'kk'             => Warga::where('is_kepala_keluarga', true)->count(),
        ];

        $warga = $query->paginate(20)->withQueryString();
        $rts   = Rt::where('rw_id', auth()->user()->rw_id)->orderBy('nomor')->get();

        return view('pages.warga.index', compact('warga', 'stats', 'rts'));
    }

    public function create(): View
    {
        $this->authorize('create', Warga::class);

        $rts = Rt::where('rw_id', auth()->user()->rw_id)->orderBy('nomor')->get();
        return view('pages.warga.create', compact('rts'));
    }

    public function store(WargaRequest $request): RedirectResponse
    {
        $this->authorize('create', Warga::class);

        $data = $request->validated();
        $data['rw_id'] = auth()->user()->rw_id;

        foreach (['ktp_path', 'kk_path', 'foto_path'] as $field) {
            if ($request->hasFile(str_replace('_path', '', $field))) {
                $data[$field] = $request->file(str_replace('_path', '', $field))
                    ->store("warga/dokumen", 'private');
            }
        }

        $warga = Warga::create($data);

        AktivitasService::log(
            'warga.tambah',
            "Warga baru ditambahkan: <b>{$warga->nama_lengkap}</b>",
            ['warga_id' => $warga->id]
        );

        return redirect()
            ->route('warga.show', $warga)
            ->with('success', "Data warga {$warga->nama_lengkap} berhasil ditambahkan.");
    }

    public function show(Warga $warga): View
    {
        $this->authorize('view', $warga);

        $warga->load([
            'rt',
            'anggotaKeluarga',
            'surat'   => fn($q) => $q->latest()->take(5),
            'pengaduan' => fn($q) => $q->latest()->take(3),
            'bansosProgram',
        ]);

        return view('pages.warga.show', compact('warga'));
    }

    public function edit(Warga $warga): View
    {
        $this->authorize('update', $warga);
        $rts = Rt::where('rw_id', auth()->user()->rw_id)->orderBy('nomor')->get();
        return view('pages.warga.edit', compact('warga', 'rts'));
    }

    public function update(WargaRequest $request, Warga $warga): RedirectResponse
    {
        $this->authorize('update', $warga);

        $data = $request->validated();

        foreach (['ktp', 'kk', 'foto'] as $doc) {
            if ($request->hasFile($doc)) {
                $data["{$doc}_path"] = $request->file($doc)->store('warga/dokumen', 'private');
            }
        }

        if ($warga->nik !== ($data['nik'] ?? $warga->nik)) {
            $data['status_verifikasi'] = 'belum';
            $data['verified_at'] = null;
        }

        $warga->update($data);

        AktivitasService::log(
            'warga.ubah',
            "Data warga diperbarui: <b>{$warga->nama_lengkap}</b>"
        );

        return redirect()
            ->route('warga.show', $warga)
            ->with('success', "Data berhasil diperbarui.");
    }

    public function verify(Request $request, Warga $warga): RedirectResponse
    {
        $this->authorize('verify', $warga);

        $request->validate([
            'status'  => ['required', 'in:terverifikasi,ditolak'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $warga->update([
            'status_verifikasi'   => $request->status,
            'verified_at'         => now(),
            'verified_by'         => auth()->id(),
            'catatan_verifikasi'  => $request->catatan,
        ]);

        $label = $request->status === 'terverifikasi' ? 'diverifikasi' : 'ditolak';

        AktivitasService::log(
            "warga.{$request->status}",
            "Data warga <b>{$warga->nama_lengkap}</b> {$label}",
            ['status' => $request->status]
        );

        if ($warga->user) {
            $warga->user->notify(
                new \App\Notifications\WargaVerifikasiNotification($warga, $request->status)
            );
        }

        return back()->with('success', "Status verifikasi berhasil diperbarui.");
    }

    public function destroy(Warga $warga): RedirectResponse
    {
        $this->authorize('delete', $warga);

        $nama = $warga->nama_lengkap;
        $warga->delete();

        AktivitasService::log('warga.hapus', "Data warga dihapus: <b>{$nama}</b>");

        return redirect()
            ->route('warga.index')
            ->with('success', "Data warga {$nama} berhasil dihapus.");
    }

    public function import(Request $request): RedirectResponse
    {
        $this->authorize('create', Warga::class);

        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120'],
        ]);

        try {
            $result = (new WargaImportService())->import(
                $request->file('file'),
                auth()->user()->rw_id,
            );

            AktivitasService::log(
                'warga.import',
                "Import data warga: <b>{$result['imported']}</b> berhasil, <b>{$result['skipped']}</b> dilewati"
            );

            return back()->with('success',
                "Import selesai: {$result['imported']} data berhasil, {$result['skipped']} dilewati."
            );
        } catch (\Exception $e) {
            return back()->with('error', "Import gagal: {$e->getMessage()}");
        }
    }

    public function export(Request $request)
    {
        $this->authorize('viewAny', Warga::class);

        $filename = 'data-warga-rw'.auth()->user()->rw?->nomor.'-'.date('Ymd').'.xlsx';
        return Excel::download(new \App\Exports\WargaExport($request->all()), $filename);
    }

    public function autocomplete(Request $request)
    {
        $results = Warga::where(function ($b) use ($request) {
            $b->where('nama_lengkap', 'like', "%{$request->q}%")
              ->orWhere('nik', 'like', "%{$request->q}%");
        })
        ->select('id', 'nama_lengkap', 'nik', 'rt_id')
        ->with('rt:id,nomor')
        ->limit(10)
        ->get()
        ->map(fn($w) => [
            'id'    => $w->id,
            'text'  => "{$w->nama_lengkap} — NIK {$w->nik}",
            'rt'    => "RT {$w->rt?->nomor}",
        ]);

        return response()->json($results);
    }
}
