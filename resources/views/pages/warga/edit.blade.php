@extends('layouts.app')
@section('page-title', 'Edit Data Warga')

@section('content')
<div class="page" style="max-width:860px">
  <div class="page__header">
    <div class="page__meta">
      <h1 class="page__title">Edit Data Warga</h1>
      <p class="page__desc">Perbarui informasi data diri warga <strong>{{ $warga->nama_lengkap }}</strong>.</p>
    </div>
    <a href="{{ route('warga.show', $warga) }}" class="btn btn--ghost">← Kembali</a>
  </div>

  @include('pages.warga._form', ['warga' => $warga, 'rts' => $rts])
</div>
@endsection
