@extends('layouts.app')
@section('page-title', 'Tambah Warga Baru')

@section('content')
<div class="page" style="max-width:860px">
  <div class="page__header">
    <div class="page__meta">
      <h1 class="page__title">Tambah Warga Baru</h1>
      <p class="page__desc">Isi formulir berikut untuk mendaftarkan warga ke database RW.</p>
    </div>
    <a href="{{ route('warga.index') }}" class="btn btn--ghost">← Kembali</a>
  </div>

  @include('pages.warga._form', ['warga' => null, 'rts' => $rts])
</div>
@endsection
