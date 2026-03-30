@extends('layouts.app')
@section('page-title', 'Surat Menyurat')

@section('content')
<div class="page">

  <div class="page__header">
    <div class="page__meta">
      <h1 class="page__title">Surat Menyurat</h1>
      <p class="page__desc">Administrasi pengajuan dan penerbitan surat warga secara digital.</p>
    </div>
    <div class="page__actions">
      <a href="{{ route('surat.create') }}" class="btn btn--primary">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Ajukan Surat
      </a>
    </div>
  </div>

  {{-- Stat strip --}}
  <div class="grid grid-cols-4" style="gap:12px;margin-bottom:20px">
    @foreach([
      ['Semua',      $stats['total'],    '#212121',  null],
      ['Menunggu',   $stats['menunggu'], 'var(--color-warning)', 'warning'],
      ['Diproses',   $stats['diproses'], 'var(--color-info)',    'info'],
      ['Selesai',    $stats['selesai'],  'var(--color-success)', 'success'],
    ] as [$label, $val, $color, $filter])
    <a href="{{ $filter ? route('surat.index', ['status'=>$filter]) : route('surat.index') }}"
       style="
         background:var(--color-surface);
         border:1px solid {{ request('status')===$filter ? $color : 'var(--color-border)' }};
         border-radius:var(--radius-lg);
         padding:16px 18px;
         text-decoration:none;
         display:block;
         transition:all 150ms;
       ">
      <div style="font-size:var(--text-xs);font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:var(--color-text-secondary);margin-bottom:6px">{{ $label }}</div>
      <div style="font-family:var(--font-display);font-size:28px;font-weight:700;color:{{ $color }}">{{ number_format($val) }}</div>
    </a>
    @endforeach
  </div>

  {{-- Filter --}}
  <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:16px">
    <div style="display:flex;align-items:center;gap:8px;background:var(--color-surface);border:1px solid var(--color-border-strong);border-radius:var(--radius-md);padding:8px 14px;flex:1;min-width:200px;max-width:360px">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--color-text-tertiary)" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama, NIK, nomor surat..."
        style="border:none;background:transparent;font-size:var(--text-sm);color:var(--color-text-primary);outline:none;width:100%;font-family:var(--font-body)">
    </div>
    <select name="jenis_surat" class="form-control" style="width:200px" onchange="this.form.submit()">
      <option value="">Semua Jenis</option>
      @foreach(\App\Models\Surat::JENIS_LIST as $key => $cfg)
        <option value="{{ $key }}" @selected(request('jenis_surat')===$key)>{{ $cfg['label'] }}</option>
      @endforeach
    </select>
    <select name="status" class="form-control" style="width:150px" onchange="this.form.submit()">
      <option value="">Semua Status</option>
      @foreach(['menunggu'=>'Menunggu','diproses'=>'Diproses','disetujui'=>'Disetujui','selesai'=>'Selesai','ditolak'=>'Ditolak'] as $v=>$l)
        <option value="{{ $v }}" @selected(request('status')===$v)>{{ $l }}</option>
      @endforeach
    </select>
    @can('manage-warga')
    <select name="rt_id" class="form-control" style="width:110px" onchange="this.form.submit()">
      <option value="">Semua RT</option>
      @foreach($rts as $rt)
        <option value="{{ $rt->id }}" @selected(request('rt_id')==$rt->id)>RT {{ $rt->nomor }}</option>
      @endforeach
    </select>
    @endcan
    @if(request()->hasAny(['q','jenis_surat','status','rt_id']))
      <a href="{{ route('surat.index') }}" class="btn btn--ghost btn--sm">✕ Reset</a>
    @endif
  </form>

  {{-- Table --}}
  <div class="card">
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>No. Surat</th>
            <th>Pemohon</th>
            <th>Jenis Surat</th>
            <th>Keperluan</th>
            <th>Tanggal Ajuan</th>
            <th>Status</th>
            <th>TTD</th>
            <th style="width:1%">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($surat as $s)
          <tr>
            <td>
              @if($s->nomor_surat)
                <span style="font-family:monospace;font-size:var(--text-xs);font-weight:600">{{ $s->nomor_surat }}</span>
              @else
                <span style="color:var(--color-text-tertiary);font-size:var(--text-xs)">Belum terbit</span>
              @endif
            </td>
            <td>
              <div style="font-weight:600;font-size:var(--text-sm)">{{ $s->warga->nama_lengkap }}</div>
              <div style="font-size:var(--text-xs);color:var(--color-text-secondary)">RT {{ $s->warga->rt?->nomor }}</div>
            </td>
            <td>
              <div style="font-size:var(--text-sm)">
                {{ \App\Models\Surat::JENIS_LIST[$s->jenis_surat]['icon'] ?? '📄' }}
                {{ $s->jenis_surat_label }}
              </div>
            </td>
            <td style="max-width:180px">
              <div style="font-size:var(--text-xs);color:var(--color-text-secondary);white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                {{ Str::limit($s->keperluan, 60) }}
              </div>
            </td>
            <td style="white-space:nowrap;font-size:var(--text-xs);color:var(--color-text-secondary)">
              {{ $s->created_at->translatedFormat('d M Y') }}<br>
              {{ $s->created_at->diffForHumans() }}
            </td>
            <td>
              @php $sc = $s->status_config @endphp
              <span class="badge badge--{{ $sc['badge'] }} badge--dot">{{ $sc['label'] }}</span>
            </td>
            <td>
              @if($s->ttd_ketua_rt_path && $s->ttd_ketua_rw_path)
                <span class="badge badge--success">✓ Lengkap</span>
              @elseif($s->ttd_ketua_rt_path)
                <span class="badge badge--warning">Setengah</span>
              @else
                <span class="badge badge--neutral">—</span>
              @endif
            </td>
            <td>
              <div style="display:flex;gap:4px;white-space:nowrap">
                <a href="{{ route('surat.show', $s) }}" class="btn btn--secondary btn--sm">Detail</a>
                @if(in_array($s->status, ['disetujui','selesai']))
                  <a href="{{ route('surat.cetak', $s) }}" class="btn btn--primary btn--sm" target="_blank">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="8 17 12 21 16 17"/><line x1="12" y1="12" x2="12" y2="21"/><path d="M20.88 18.09A5 5 0 0 0 18 9h-1.26A8 8 0 1 0 3 16.29"/></svg>
                    PDF
                  </a>
                @endif
              </div>
            </td>
          </tr>
          @empty
          <tr><td colspan="8" style="padding:0">
            <div class="empty-state">
              <div class="empty-state__icon">📄</div>
              <div class="empty-state__title">Tidak ada surat ditemukan</div>
              <p class="empty-state__desc">Belum ada pengajuan surat atau filter tidak cocok.</p>
              <a href="{{ route('surat.create') }}" class="btn btn--primary" style="margin-top:16px">+ Ajukan Surat</a>
            </div>
          </td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="card__footer" style="display:flex;align-items:center;justify-content:space-between">
      <span>{{ $surat->firstItem() }}–{{ $surat->lastItem() }} dari {{ number_format($surat->total()) }} surat</span>
      {{ $surat->links('vendor.pagination.simple') }}
    </div>
  </div>

</div>
@endsection
