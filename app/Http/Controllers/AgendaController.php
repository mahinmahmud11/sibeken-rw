<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\AgendaPeserta;
use App\Models\Rt;
use App\Services\AktivitasService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AgendaController extends Controller
{
    public function index(Request $request): View
    {
        $query = Agenda::with('rt')
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->kategori, fn($q) => $q->where('kategori', $request->kategori))
            ->when(!$request->status, fn($q) => $q->where('status', '!=', 'dibatalkan'))
            ->orderBy('tanggal_mulai');

        $upcoming = (clone $query)
            ->where('tanggal_mulai', '>=', now())
            ->where('status', 'published')
            ->take(5)
            ->get();

        $agenda = $query->paginate(12)->withQueryString();

        return view('pages.agenda.index', compact('agenda', 'upcoming'));
    }

    public function create(): View
    {
        $this->authorize('pengurus-rw');
        $rts = Rt::where('rw_id', auth()->user()->rw_id)->orderBy('nomor')->get();
        return view('pages.agenda.create', compact('rts'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('pengurus-rw');

        $data = $request->validate([
            'judul'          => ['required', 'string', 'max:200'],
            'kategori'       => ['required', 'in:' . implode(',', array_keys(Agenda::KATEGORI))],
            'deskripsi'      => ['nullable', 'string', 'max:3000'],
            'lokasi'         => ['nullable', 'string', 'max:255'],
            'tanggal_mulai'  => ['required', 'date'],
            'tanggal_selesai'=> ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'target_rt_id'   => ['nullable', 'exists:rts,id'],
            'is_wajib_hadir' => ['boolean'],
        ]);

        $data['rw_id']      = auth()->user()->rw_id;
        $data['dibuat_oleh'] = auth()->id();
        $data['status']      = 'draft';

        $agenda = Agenda::create($data);
        AktivitasService::log('agenda.buat', "Agenda dibuat: <b>{$agenda->judul}</b>", subject: $agenda);

        return redirect()->route('agenda.show', $agenda)->with('success', 'Agenda berhasil dibuat.');
    }

    public function show(Agenda $agenda): View
    {
        $agenda->load(['rt', 'dibuatOleh', 'peserta' => fn($q) => $q->with('warga')]);
        return view('pages.agenda.show', compact('agenda'));
    }

    public function edit(Agenda $agenda): View
    {
        $this->authorize('pengurus-rw');
        $rts = Rt::where('rw_id', auth()->user()->rw_id)->orderBy('nomor')->get();
        return view('pages.agenda.edit', compact('agenda', 'rts'));
    }

    public function update(Request $request, Agenda $agenda): RedirectResponse
    {
        $this->authorize('pengurus-rw');

        $agenda->update($request->validate([
            'judul'          => ['required', 'string', 'max:200'],
            'kategori'       => ['required', 'string'],
            'deskripsi'      => ['nullable', 'string'],
            'lokasi'         => ['nullable', 'string', 'max:255'],
            'tanggal_mulai'  => ['required', 'date'],
            'tanggal_selesai'=> ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'target_rt_id'   => ['nullable', 'exists:rts,id'],
            'is_wajib_hadir' => ['boolean'],
        ]));

        return redirect()->route('agenda.show', $agenda)->with('success', 'Agenda diperbarui.');
    }

    public function publish(Agenda $agenda): RedirectResponse
    {
        $this->authorize('pengurus-rw');

        $agenda->update(['status' => 'published']);

        AktivitasService::log('agenda.publish', "Agenda dipublikasikan: <b>{$agenda->judul}</b>", subject: $agenda);

        \App\Models\User::where('rw_id', $agenda->rw_id)
            ->where('role', 'warga')
            ->get()
            ->each(fn($u) => $u->notify(new \App\Notifications\AgendaNotification($agenda)));

        return back()->with('success', 'Agenda dipublikasikan ke semua warga.');
    }

    public function absensi(Request $request, Agenda $agenda): RedirectResponse
    {
        $this->authorize('pengurus-rw');

        $request->validate([
            'warga_id' => ['required', 'exists:warga,id'],
            'status'   => ['required', 'in:hadir,tidak_hadir,izin'],
        ]);

        AgendaPeserta::updateOrCreate(
            ['agenda_id' => $agenda->id, 'warga_id' => $request->warga_id],
            ['status' => $request->status, 'hadir_at' => $request->status === 'hadir' ? now() : null]
        );

        return back()->with('success', 'Absensi dicatat.');
    }

    public function destroy(Agenda $agenda): RedirectResponse
    {
        $this->authorize('pengurus-rw');
        $agenda->update(['status' => 'dibatalkan']);
        return redirect()->route('agenda.index')->with('success', 'Agenda dibatalkan.');
    }
}
