@extends('layouts.app')
@section('page-title', 'Edit Agenda')

@section('content')
<div class="page" style="max-width:800px">

  <div class="page__header">
    <div class="page__meta">
      <h1 class="page__title">Edit Agenda: {{ $agenda->judul }}</h1>
      <p class="page__desc">Modifikasi detail kegiatan RW {{ auth()->user()->rw?->nomor }}.</p>
    </div>
    <a href="{{ route('agenda.show', $agenda) }}" class="btn btn--ghost">← Batal</a>
  </div>

  <form method="POST" action="{{ route('agenda.update', $agenda) }}">
    @csrf
    @method('PUT')
    @include('pages.agenda._form')

    <div style="display:flex;gap:12px;justify-content:flex-end;margin-top:20px">
      <button type="submit" class="btn btn--primary">💾 Simpan Perubahan</button>
    </div>
  </form>

</div>
@endsection
