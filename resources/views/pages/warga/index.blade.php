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
