@extends('layouts.app')
@section('page-title', 'Buat Program Bansos Baru')

@section('content')
<div class="page" style="max-width:800px">

  <div class="page__header">
    <div class="page__meta">
      <h1 class="page__title">Program Bansos Baru</h1>
      <p class="page__desc">Siapkan program penyaluran bantuan sosial baru untuk warga RW {{ auth()->user()->rw?->nomor }}.</p>
    </div>
    <a href="{{ route('bansos.index') }}" class="btn btn--ghost">← Batal</a>
  </div>

  <form method="POST" action="{{ route('bansos.store') }}">
    @csrf
    @include('pages.bansos._form')

    <div style="display:flex;gap:12px;justify-content:flex-end;margin-top:20px">
      <button type="submit" class="btn btn--primary">🚀 Buat & Siapkan Penerima</button>
    </div>
  </form>

</div>
@endsection
