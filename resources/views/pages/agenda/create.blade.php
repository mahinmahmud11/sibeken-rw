@extends('layouts.app')
@section('page-title', 'Buat Agenda Baru')

@section('content')
<div class="page" style="max-width:800px">

  <div class="page__header">
    <div class="page__meta">
      <h1 class="page__title">Buat Agenda Kegiatan</h1>
      <p class="page__desc">Jadwalkan kegiatan baru untuk warga RW {{ auth()->user()->rw?->nomor }}.</p>
    </div>
    <a href="{{ route('agenda.index') }}" class="btn btn--ghost">← Batal</a>
  </div>

  <form method="POST" action="{{ route('agenda.store') }}">
    @csrf
    @include('pages.agenda._form')

    <div style="display:flex;gap:12px;justify-content:flex-end;margin-top:20px">
      <button type="submit" name="status" value="draft" class="btn btn--secondary">Simpan Draft</button>
      <button type="submit" name="status" value="published" class="btn btn--primary">🚀 Publikasikan</button>
    </div>
  </form>

</div>
@endsection
