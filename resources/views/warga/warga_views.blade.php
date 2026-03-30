{{-- ════════════════════════════════════════════════════════════
  WARGA INDEX — resources/views/pages/warga/index.blade.php
════════════════════════════════════════════════════════════ --}}
@extends('layouts.app')
@section('page-title', 'Data Warga')

@section('content')
<div class="page">

  {{-- Header --}}
  <div class="page__header">
    <div class="page__meta">
      <h1 class="page__title">Data Warga</h1>
      <p class="page__desc">Database penduduk RW {{ auth()->user()->rw?->nomor }} — kelola data individu dan keluarga.</p>
    </div>
    <div class="page__actions">
      @can('manage-warga')
        <button
          class="btn btn--secondary"
          onclick="document.getElementById('import-modal').style.display='flex'"
        >
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 16 12 12 8 16"/><line x1="12" y1="12" x2="12" y2="21"/><path d="M20.39 18.39A5 5 0 0 0 18 9h-1.26A8 8 0 1 0 3 16.3"/></svg>
          Import Excel
        </button>
        <a href="{{ route('warga.export', request()->all()) }}" class="btn btn--secondary">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="8 17 12 21 16 17"/><line x1="12" y1="12" x2="12" y2="21"/><path d="M20.88 18.09A5 5 0 0 0 18 9h-1.26A8 8 0 1 0 3 16.29"/></svg>
          Export
        </a>
        <a href="{{ route('warga.create') }}" class="btn btn--primary">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
          Tambah Warga
        </a>
      @endcan
    </div>
  </div>

  {{-- Stat strip --}}
  <div class="grid grid-cols-4" style="gap:12px;margin-bottom:20px">
    @foreach([
      ['label'=>'Total Warga',   'val'=>$stats['total'],         'color'=>'var(--prim-blue-700)'],
      ['label'=>'Terverifikasi', 'val'=>$stats['terverifikasi'], 'color'=>'var(--color-success)'],
      ['label'=>'Belum Verif.',  'val'=>$stats['belum'],         'color'=>'var(--color-warning)'],
      ['label'=>'Kepala KK',     'val'=>$stats['kk'],            'color'=>'var(--prim-teal-700)'],
    ] as $s)
    <div style="
      background:var(--color-surface);
      border:1px solid var(--color-border);
      border-radius:var(--radius-lg);
      padding:16px 18px;
    ">
      <div style="font-size:var(--text-xs);font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:var(--color-text-secondary);margin-bottom:6px">
        {{ $s['label'] }}
      </div>
      <div style="font-family:var(--font-display);font-size:28px;font-weight:700;color:{{ $s['color'] }}">
        {{ number_format($s['val']) }}
      </div>
    </div>
    @endforeach
  </div>

  {{-- Filter bar --}}
  <form method="GET" action="{{ route('warga.index') }}" style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:16px">
    <div style="display:flex;align-items:center;gap:8px;background:var(--color-surface);border:1px solid var(--color-border-strong);border-radius:var(--radius-md);padding:8px 14px;flex:1;min-width:200px;max-width:360px">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--color-text-tertiary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      <input type="search" name="q" value="{{ request('q') }}"
        placeholder="Cari nama, NIK, atau No. KK..."
        style="border:none;background:transparent;font-size:var(--text-sm);color:var(--color-text-primary);outline:none;width:100%;font-family:var(--font-body)">
    </div>

    <select name="rt_id" class="form-control" style="width:120px" onchange="this.form.submit()">
      <option value="">Semua RT</option>
      @foreach($rts as $rt)
        <option value="{{ $rt->id }}" @selected(request('rt_id') == $rt->id)>RT {{ $rt->nomor }}</option>
      @endforeach
    </select>

    <select name="status_verifikasi" class="form-control" style="width:170px" onchange="this.form.submit()">
      <option value="">Semua Status</option>
      <option value="terverifikasi" @selected(request('status_verifikasi')==='terverifikasi')>Terverifikasi</option>
      <option value="belum"         @selected(request('status_verifikasi')==='belum')>Belum Verifikasi</option>
      <option value="ditolak"       @selected(request('status_verifikasi')==='ditolak')>Ditolak</option>
    </select>

    <label style="display:flex;align-items:center;gap:8px;font-size:var(--text-sm);color:var(--color-text-secondary);cursor:pointer;background:var(--color-surface);border:1px solid var(--color-border-strong);border-radius:var(--radius-md);padding:8px 14px">
      <input type="checkbox" name="kepala_only" value="1" @checked(request('kepala_only')) onchange="this.form.submit()">
      Kepala KK saja
    </label>

    @if(request()->hasAny(['q','rt_id','status_verifikasi','kepala_only']))
      <a href="{{ route('warga.index') }}" class="btn btn--ghost btn--sm">✕ Reset</a>
    @endif
  </form>

  {{-- Table --}}
  <div class="card">
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Nama</th>
            <th>NIK</th>
            <th>No. KK</th>
            <th>RT</th>
            <th>Usia</th>
            <th>BPJS</th>
            <th>Status</th>
            <th style="width:1%;white-space:nowrap">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($warga as $w)
          <tr>
            <td>
              <div style="display:flex;align-items:center;gap:10px">
                <div style="width:34px;height:34px;border-radius:50%;background:{{ $w->user?->avatarColor() ?? 'var(--prim-blue-600)' }};display:flex;align-items:center;justify-content:center;font-family:var(--font-display);font-size:11px;font-weight:700;color:#fff;flex-shrink:0">
                  {{ strtoupper(substr($w->nama_lengkap,0,2)) }}
                </div>
                <div>
                  <div style="font-weight:600;font-size:var(--text-sm)">{{ $w->nama_lengkap }}</div>
                  <div style="font-size:var(--text-xs);color:var(--color-text-secondary)">
                    {{ $w->is_kepala_keluarga ? 'Kepala KK' : ($w->status_dalam_keluarga ?? '—') }}
                    · {{ $w->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                  </div>
                </div>
              </div>
            </td>
            <td style="font-family:monospace;font-size:var(--text-xs)">{{ $w->nik }}</td>
            <td style="font-family:monospace;font-size:var(--text-xs)">{{ $w->no_kk }}</td>
            <td><span style="font-weight:600">RT {{ $w->rt?->nomor }}</span></td>
            <td>{{ $w->umur }} th</td>
            <td>
              @if($w->bpjs_kesehatan)
                <span class="badge badge--success">Aktif</span>
              @else
                <span class="badge badge--neutral">—</span>
              @endif
            </td>
            <td>
              @php $sv = $w->status_verifikasi_label @endphp
              <span class="badge badge--{{ $sv['badge'] }} badge--dot">{{ $sv['label'] }}</span>
            </td>
            <td>
              <div style="display:flex;gap:4px">
                <a href="{{ route('warga.show', $w) }}" class="btn btn--secondary btn--sm">Detail</a>
                @can('update', $w)
                  <a href="{{ route('warga.edit', $w) }}" class="btn btn--ghost btn--sm">Edit</a>
                @endcan
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="8" style="padding:0">
              <div class="empty-state">
                <div class="empty-state__icon">👥</div>
                <div class="empty-state__title">Tidak ada warga ditemukan</div>
                <p class="empty-state__desc">Coba ubah filter pencarian atau tambah data warga baru.</p>
                @can('manage-warga')
                  <a href="{{ route('warga.create') }}" class="btn btn--primary" style="margin-top:16px">+ Tambah Warga</a>
                @endcan
              </div>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="card__footer" style="display:flex;align-items:center;justify-content:space-between">
      <span>{{ $warga->firstItem() }}–{{ $warga->lastItem() }} dari {{ number_format($warga->total()) }} warga</span>
      {{ $warga->links('vendor.pagination.simple') }}
    </div>
  </div>

</div>

{{-- Import Modal --}}
<div id="import-modal" class="modal-backdrop" style="display:none">
  <div class="modal">
    <div class="modal__header">
      <h2 class="modal__title">Import Data Warga dari Excel</h2>
      <button type="button" class="modal__close" onclick="document.getElementById('import-modal').style.display='none'">✕</button>
    </div>
    <form method="POST" action="{{ route('warga.import') }}" enctype="multipart/form-data">
      @csrf
      <div class="modal__body">
        <div class="alert alert--info" style="margin-bottom:16px">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:2px"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
          <div>Format kolom: <strong>NIK | No KK | Nama Lengkap | JK | Tempat Lahir | Tanggal Lahir | Agama | Status Kawin | Pekerjaan | Pendidikan | Alamat | No RT</strong>
          <br><a href="#" style="color:var(--color-info)">Unduh template Excel</a></div>
        </div>
        <div class="form-group">
          <label class="form-label form-label--required">File Excel (.xlsx, .xls, .csv)</label>
          <input type="file" name="file" accept=".xlsx,.xls,.csv" class="form-control" required>
          <div class="form-hint">Maksimal 5MB. Data dengan NIK yang sudah ada akan diperbarui.</div>
        </div>
      </div>
      <div class="modal__footer">
        <button type="button" class="btn btn--ghost" onclick="document.getElementById('import-modal').style.display='none'">Batal</button>
        <button type="submit" class="btn btn--primary">Upload & Import</button>
      </div>
    </form>
  </div>
</div>

@endsection

{{-- ════════════════════════════════════════════════════════════
  WARGA CREATE/EDIT FORM
  resources/views/pages/warga/form.blade.php
  (Di-include dari create.blade.php dan edit.blade.php)
════════════════════════════════════════════════════════════ --}}

{{-- resources/views/pages/warga/create.blade.php --}}
{{--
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
--}}

{{-- ════════════════════════════════════════════════════
  PARTIAL FORM — resources/views/pages/warga/_form.blade.php
════════════════════════════════════════════════════ --}}
@php
  $isEdit  = isset($warga) && $warga !== null;
  $action  = $isEdit ? route('warga.update', $warga) : route('warga.store');
  $method  = $isEdit ? 'PUT' : 'POST';
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" id="warga-form">
  @csrf
  @method($method)

  {{-- ── Seksi Identitas ── --}}
  <div class="card" style="margin-bottom:16px">
    <div class="card__header">
      <div class="card__title">Identitas Diri</div>
    </div>
    <div class="card__body">
      <div class="grid grid-cols-2" style="gap:16px">

        <div class="form-group">
          <label class="form-label form-label--required" for="nik">NIK</label>
          <input type="text" id="nik" name="nik" class="form-control {{ $errors->has('nik') ? 'form-control--error' : '' }}"
            value="{{ old('nik', $warga?->nik) }}"
            placeholder="16 digit NIK" maxlength="16" inputmode="numeric" pattern="\d{16}">
          @error('nik')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
          <label class="form-label form-label--required" for="no_kk">Nomor Kartu Keluarga</label>
          <input type="text" id="no_kk" name="no_kk" class="form-control {{ $errors->has('no_kk') ? 'form-control--error' : '' }}"
            value="{{ old('no_kk', $warga?->no_kk) }}"
            placeholder="16 digit No. KK" maxlength="16" inputmode="numeric">
          @error('no_kk')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-group" style="grid-column:span 2">
          <label class="form-label form-label--required" for="nama_lengkap">Nama Lengkap</label>
          <input type="text" id="nama_lengkap" name="nama_lengkap" class="form-control {{ $errors->has('nama_lengkap') ? 'form-control--error' : '' }}"
            value="{{ old('nama_lengkap', $warga?->nama_lengkap) }}"
            placeholder="Sesuai KTP">
          @error('nama_lengkap')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
          <label class="form-label form-label--required" for="jenis_kelamin">Jenis Kelamin</label>
          <select id="jenis_kelamin" name="jenis_kelamin" class="form-control">
            <option value="L" @selected(old('jenis_kelamin', $warga?->jenis_kelamin) === 'L')>Laki-laki</option>
            <option value="P" @selected(old('jenis_kelamin', $warga?->jenis_kelamin) === 'P')>Perempuan</option>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label form-label--required" for="agama">Agama</label>
          <select id="agama" name="agama" class="form-control">
            @foreach(['Islam','Kristen','Katolik','Hindu','Buddha','Konghucu','Lainnya'] as $ag)
              <option value="{{ $ag }}" @selected(old('agama', $warga?->agama) === $ag)>{{ $ag }}</option>
            @endforeach
          </select>
        </div>

        <div class="form-group">
          <label class="form-label form-label--required" for="tempat_lahir">Tempat Lahir</label>
          <input type="text" id="tempat_lahir" name="tempat_lahir" class="form-control"
            value="{{ old('tempat_lahir', $warga?->tempat_lahir) }}" placeholder="Kota lahir">
        </div>

        <div class="form-group">
          <label class="form-label form-label--required" for="tanggal_lahir">Tanggal Lahir</label>
          <input type="date" id="tanggal_lahir" name="tanggal_lahir" class="form-control"
            value="{{ old('tanggal_lahir', $warga?->tanggal_lahir?->format('Y-m-d')) }}"
            max="{{ date('Y-m-d') }}">
        </div>

        <div class="form-group">
          <label class="form-label form-label--required" for="status_perkawinan">Status Perkawinan</label>
          <select id="status_perkawinan" name="status_perkawinan" class="form-control">
            @foreach(['Belum Kawin','Kawin','Cerai Hidup','Cerai Mati'] as $sp)
              <option value="{{ $sp }}" @selected(old('status_perkawinan', $warga?->status_perkawinan) === $sp)>{{ $sp }}</option>
            @endforeach
          </select>
        </div>

        <div class="form-group">
          <label class="form-label" for="golongan_darah">Golongan Darah</label>
          <select id="golongan_darah" name="golongan_darah" class="form-control">
            <option value="">Tidak diketahui</option>
            @foreach(['A','B','AB','O','A+','A-','B+','B-','AB+','AB-','O+','O-'] as $gb)
              <option value="{{ $gb }}" @selected(old('golongan_darah', $warga?->golongan_darah) === $gb)>{{ $gb }}</option>
            @endforeach
          </select>
        </div>

        <div class="form-group">
          <label class="form-label" for="pekerjaan">Pekerjaan</label>
          <input type="text" id="pekerjaan" name="pekerjaan" class="form-control"
            value="{{ old('pekerjaan', $warga?->pekerjaan) }}" placeholder="Pekerjaan saat ini">
        </div>

        <div class="form-group">
          <label class="form-label" for="pendidikan">Pendidikan Terakhir</label>
          <select id="pendidikan" name="pendidikan" class="form-control">
            <option value="">— Pilih —</option>
            @foreach(['Tidak Sekolah','SD/Sederajat','SMP/Sederajat','SMA/Sederajat','D1/D2','D3','S1','S2','S3'] as $pd)
              <option value="{{ $pd }}" @selected(old('pendidikan', $warga?->pendidikan) === $pd)>{{ $pd }}</option>
            @endforeach
          </select>
        </div>

      </div>
    </div>
  </div>

  {{-- ── Seksi Domisili ── --}}
  <div class="card" style="margin-bottom:16px">
    <div class="card__header"><div class="card__title">Domisili & Keluarga</div></div>
    <div class="card__body">
      <div class="grid grid-cols-2" style="gap:16px">

        <div class="form-group">
          <label class="form-label form-label--required" for="rt_id">RT</label>
          <select id="rt_id" name="rt_id" class="form-control">
            @foreach($rts as $rt)
              <option value="{{ $rt->id }}" @selected(old('rt_id', $warga?->rt_id) == $rt->id)>RT {{ $rt->nomor }}</option>
            @endforeach
          </select>
        </div>

        <div class="form-group">
          <label class="form-label" for="status_domisili">Status Domisili</label>
          <select id="status_domisili" name="status_domisili" class="form-control">
            @foreach(['tetap'=>'Tetap','kontrak'=>'Kontrak','kos'=>'Kos','numpang'=>'Numpang'] as $val => $lbl)
              <option value="{{ $val }}" @selected(old('status_domisili', $warga?->status_domisili) === $val)>{{ $lbl }}</option>
            @endforeach
          </select>
        </div>

        <div class="form-group" style="grid-column:span 2">
          <label class="form-label" for="alamat">Alamat Lengkap</label>
          <textarea id="alamat" name="alamat" class="form-control" rows="3" placeholder="Jalan, No. rumah, Blok...">{{ old('alamat', $warga?->alamat) }}</textarea>
        </div>

        <div class="form-group">
          <label class="form-label" for="status_dalam_keluarga">Status dalam Keluarga</label>
          <input type="text" id="status_dalam_keluarga" name="status_dalam_keluarga" class="form-control"
            value="{{ old('status_dalam_keluarga', $warga?->status_dalam_keluarga) }}"
            placeholder="Kepala / Istri / Anak / Menantu / ...">
        </div>

        <div class="form-group" style="display:flex;align-items:center;gap:12px;margin-top:32px">
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:var(--text-sm)">
            <input type="checkbox" name="is_kepala_keluarga" value="1"
              @checked(old('is_kepala_keluarga', $warga?->is_kepala_keluarga))
              style="width:16px;height:16px;accent-color:var(--color-brand)">
            <span>Kepala Keluarga</span>
          </label>
        </div>

      </div>
    </div>
  </div>

  {{-- ── Seksi Program Sosial ── --}}
  <div class="card" style="margin-bottom:16px">
    <div class="card__header"><div class="card__title">Program Sosial & Kesehatan</div></div>
    <div class="card__body">
      <div class="grid grid-cols-2" style="gap:16px">

        <div class="form-group">
          <label class="form-label">BPJS Kesehatan</label>
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:var(--text-sm)">
            <input type="checkbox" name="bpjs_kesehatan" value="1"
              @checked(old('bpjs_kesehatan', $warga?->bpjs_kesehatan))
              id="bpjs-cb"
              style="width:16px;height:16px;accent-color:var(--color-brand)">
            Memiliki BPJS Kesehatan
          </label>
        </div>

        <div class="form-group" id="no-bpjs-field" style="{{ old('bpjs_kesehatan', $warga?->bpjs_kesehatan) ? '' : 'display:none' }}">
          <label class="form-label" for="no_bpjs_kesehatan">Nomor BPJS Kesehatan</label>
          <input type="text" id="no_bpjs_kesehatan" name="no_bpjs_kesehatan" class="form-control"
            value="{{ old('no_bpjs_kesehatan', $warga?->no_bpjs_kesehatan) }}" placeholder="13 digit">
        </div>

        <div class="form-group">
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:var(--text-sm)">
            <input type="checkbox" name="bpjs_ketenagakerjaan" value="1"
              @checked(old('bpjs_ketenagakerjaan', $warga?->bpjs_ketenagakerjaan))
              style="width:16px;height:16px;accent-color:var(--color-brand)">
            Memiliki BPJS Ketenagakerjaan
          </label>
        </div>

        <div class="form-group">
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:var(--text-sm)">
            <input type="checkbox" name="is_dtks" value="1"
              @checked(old('is_dtks', $warga?->is_dtks))
              style="width:16px;height:16px;accent-color:var(--color-brand)">
            Terdaftar dalam DTKS (Data Terpadu Kesejahteraan Sosial)
          </label>
        </div>

      </div>
    </div>
  </div>

  {{-- ── Seksi Dokumen ── --}}
  <div class="card" style="margin-bottom:24px">
    <div class="card__header"><div class="card__title">Dokumen Pendukung</div></div>
    <div class="card__body">
      <div class="grid grid-cols-3" style="gap:16px">
        @foreach([['ktp','Foto KTP'],['kk','Foto Kartu Keluarga'],['foto','Pas Foto']] as [$field, $label])
        <div class="form-group">
          <label class="form-label" for="{{ $field }}">{{ $label }}</label>
          @if($warga && $warga->{"{$field}_path"})
            <div style="margin-bottom:8px;font-size:var(--text-xs);color:var(--color-success)">✓ Sudah diupload</div>
          @endif
          <input type="file" id="{{ $field }}" name="{{ $field }}"
            class="form-control"
            accept="{{ $field === 'foto' ? '.jpg,.jpeg,.png' : '.jpg,.jpeg,.png,.pdf' }}">
          <div class="form-hint">{{ $field === 'foto' ? 'JPG/PNG, maks. 1MB' : 'JPG/PNG/PDF, maks. 2MB' }}</div>
        </div>
        @endforeach
      </div>
    </div>
  </div>

  {{-- Actions --}}
  <div style="display:flex;gap:10px;justify-content:flex-end">
    <a href="{{ route('warga.index') }}" class="btn btn--ghost">Batal</a>
    <button type="submit" class="btn btn--primary">
      {{ $isEdit ? 'Perbarui Data' : 'Simpan Data Warga' }}
    </button>
  </div>

</form>

@push('scripts')
<script>
  // Toggle no BPJS field
  document.getElementById('bpjs-cb').addEventListener('change', function() {
    document.getElementById('no-bpjs-field').style.display = this.checked ? '' : 'none';
  });

  // NIK formatter
  document.getElementById('nik').addEventListener('input', function() {
    this.value = this.value.replace(/\D/g, '').slice(0, 16);
  });
  document.getElementById('no_kk').addEventListener('input', function() {
    this.value = this.value.replace(/\D/g, '').slice(0, 16);
  });
</script>
@endpush
