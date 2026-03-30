@extends('layouts.app')
@section('page-title', 'Edit Program Bansos')

@section('content')
<div class="page" style="max-width:800px">

  <div class="page__header">
    <div class="page__meta">
      <h1 class="page__title">Edit Program: {{ $banso->nama }}</h1>
      <p class="page__desc">Perbarui informasi program bantuan RW {{ auth()->user()->rw?->nomor }}.</p>
    </div>
    <a href="{{ route('bansos.show', $banso) }}" class="btn btn--ghost">← Batal</a>
  </div>

  <form method="POST" action="{{ route('bansos.update', $banso) }}">
    @csrf
    @method('PUT')
    @include('pages.bansos._form')

    <div style="display:flex;gap:12px;justify-content:flex-end;margin-top:20px">
      <button type="submit" class="btn btn--primary">💾 Simpan Perubahan</button>
    </div>
  </form>

</div>
@endsection
