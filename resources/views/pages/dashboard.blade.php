{{--
  SI BEKEN — Dashboard Page
  resources/views/pages/dashboard.blade.php
--}}
@extends('layouts.app')

@section('page-title', 'Dashboard')

@section('content')
<div class="page">

  {{-- ── Page header ──────────────────────────────────────── --}}
  <div class="page__header">
    <div class="page__meta">
      <h1 class="page__title">Selamat datang, {{ auth()->user()->firstName() }} 👋</h1>
      <p class="page__desc">
        RW {{ auth()->user()->rw?->nomor ?? '001' }} ·
        {{ now()->translatedFormat('l, d F Y') }}
      </p>
    </div>
    <div class="page__actions">
      <a href="{{ route('surat.create') }}" class="btn btn--primary">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Buat Surat Baru
      </a>
    </div>
  </div>

  {{-- ── Stat cards ────────────────────────────────────────── --}}
  <div class="grid grid-cols-4 mb-5" style="--gap:14px; gap:14px">

    <div class="stat-card stat-card--blue">
      <div class="stat-card__icon">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--prim-blue-700)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
          <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
          <circle cx="9" cy="7" r="4"/>
          <path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
        </svg>
      </div>
      <div class="stat-card__label">Total Warga</div>
      <div class="stat-card__value">{{ number_format($stats['total_warga']) }}</div>
      <div class="stat-card__delta stat-card__delta--up">
        ↑ {{ $stats['warga_baru_bulan_ini'] }} bulan ini
      </div>
    </div>

    <div class="stat-card stat-card--green">
      <div class="stat-card__icon">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--prim-green-700)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
          <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
          <polyline points="9 22 9 12 15 12 15 22"/>
        </svg>
      </div>
      <div class="stat-card__label">Total KK</div>
      <div class="stat-card__value">{{ number_format($stats['total_kk']) }}</div>
      <div class="stat-card__delta stat-card__delta--neutral">
        {{ $stats['jumlah_rt'] }} RT terdaftar
      </div>
    </div>

    <div class="stat-card stat-card--amber">
      <div class="stat-card__icon">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--prim-amber-700)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
          <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
          <line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
        </svg>
      </div>
      <div class="stat-card__label">Pengaduan Aktif</div>
      <div class="stat-card__value">{{ $stats['pengaduan_aktif'] }}</div>
      @if($stats['pengaduan_baru_hari_ini'] > 0)
      <div class="stat-card__delta stat-card__delta--down">
        ↑ {{ $stats['pengaduan_baru_hari_ini'] }} baru hari ini
      </div>
      @else
      <div class="stat-card__delta stat-card__delta--neutral">Tidak ada yang baru</div>
      @endif
    </div>

    <div class="stat-card stat-card--teal">
      <div class="stat-card__icon">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--prim-teal-700)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
          <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
          <polyline points="14 2 14 8 20 8"/>
        </svg>
      </div>
      <div class="stat-card__label">Surat Pending</div>
      <div class="stat-card__value">{{ $stats['surat_pending'] }}</div>
      <div class="stat-card__delta stat-card__delta--neutral">Menunggu persetujuan</div>
    </div>

  </div>

  {{-- ── 2-column grid ─────────────────────────────────────── --}}
  <div class="grid" style="grid-template-columns: 1fr 360px; gap: 16px; margin-bottom:16px">

    {{-- Surat pending --}}
    <div class="card">
      <div class="card__header">
        <div>
          <div class="card__title">Surat Menunggu Persetujuan</div>
          <div class="card__subtitle">Perlu tindakan segera</div>
        </div>
        <div class="card__actions">
          @if($suratPending->count() > 0)
            <span class="badge badge--warning badge--dot">{{ $suratPending->count() }} pending</span>
          @endif
          <a href="{{ route('surat.index') }}" class="btn btn--ghost btn--sm">Lihat semua</a>
        </div>
      </div>
      <div class="card__body--flush">

        @forelse($suratPending as $surat)
          <div style="
            display: flex;
            align-items: center;
            gap: var(--space-3);
            padding: var(--space-3) var(--space-5);
            border-bottom: 1px solid var(--color-border);
            transition: background var(--ease-fast);
          " onmouseenter="this.style.background='var(--prim-blue-50)'" onmouseleave="this.style.background=''">
            <x-avatar :name="$surat->warga->nama_lengkap" size="sm" />
            <div style="flex:1;min-width:0">
              <div style="font-weight:600;font-size:var(--text-sm);white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                {{ $surat->jenis_surat_label }}
              </div>
              <div style="font-size:var(--text-xs);color:var(--color-text-secondary)">
                {{ $surat->warga->nama_lengkap }} · RT {{ $surat->warga->rt }}
              </div>
            </div>
            <div style="font-size:var(--text-xs);color:var(--color-text-tertiary);white-space:nowrap">
              {{ $surat->created_at->diffForHumans() }}
            </div>
            <a href="{{ route('surat.show', $surat) }}" class="btn btn--primary btn--sm">Tinjau</a>
          </div>
        @empty
          <x-empty-state icon="✅" title="Semua beres!" desc="Tidak ada surat yang menunggu persetujuan." />
        @endforelse

      </div>
    </div>

    {{-- Aktivitas terbaru + Status sistem --}}
    <div style="display:flex;flex-direction:column;gap:16px">

      {{-- Aktivitas --}}
      <div class="card">
        <div class="card__header">
          <div class="card__title">Aktivitas Terbaru</div>
        </div>
        <div class="card__body" style="padding:0">
          @foreach($aktivitas as $item)
            <div style="
              display:flex;
              align-items:flex-start;
              gap:var(--space-3);
              padding:var(--space-3) var(--space-4);
              border-bottom:1px solid var(--color-border);
            ">
              <div style="
                width:8px;height:8px;border-radius:50%;
                background:{{ $item['color'] }};
                flex-shrink:0;margin-top:6px;
              "></div>
              <div style="flex:1;min-width:0">
                <div style="font-size:var(--text-sm);line-height:1.5">{!! $item['text'] !!}</div>
                <div style="font-size:var(--text-xs);color:var(--color-text-tertiary);margin-top:2px">
                  {{ $item['time'] }}
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>

      {{-- Status Sistem --}}
      <div class="card">
        <div class="card__header">
          <div class="card__title">Status Sistem</div>
        </div>
        <div class="card__body" style="padding: 0 var(--space-4)">
          @foreach([
            ['label' => 'Server',         'val' => 'Online',    'ok' => true],
            ['label' => 'Database',       'val' => 'Aktif',     'ok' => true],
            ['label' => 'Backup Terakhir','val' => '3 jam lalu','ok' => true],
          ] as $row)
          <div style="
            display:flex;align-items:center;gap:var(--space-3);
            padding:var(--space-3) 0;
            border-bottom:1px solid var(--color-border);
            font-size:var(--text-sm);
          ">
            <span style="width:8px;height:8px;border-radius:50%;background:{{ $row['ok'] ? 'var(--color-success)' : 'var(--color-danger)' }};flex-shrink:0"></span>
            <span style="flex:1;color:var(--color-text-secondary)">{{ $row['label'] }}</span>
            <span style="font-weight:600;color:{{ $row['ok'] ? 'var(--color-success)' : 'var(--color-danger)' }}">{{ $row['val'] }}</span>
          </div>
          @endforeach
        </div>
      </div>

    </div>

  </div>

  {{-- ── Pengaduan terbaru ─────────────────────────────────── --}}
  <div class="card">
    <div class="card__header">
      <div>
        <div class="card__title">Pengaduan Terbaru</div>
        <div class="card__subtitle">Membutuhkan respons dari pengurus</div>
      </div>
      <a href="{{ route('pengaduan.index') }}" class="btn btn--ghost btn--sm">Lihat semua →</a>
    </div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Pelapor</th>
            <th>Kategori</th>
            <th>Laporan</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($pengaduanTerbaru as $p)
            <tr>
              <td>
                <div style="display:flex;align-items:center;gap:var(--space-2)">
                  <x-avatar :name="$p->warga->nama_lengkap" size="sm" />
                  <div>
                    <div class="table-cell-primary">{{ $p->warga->nama_lengkap }}</div>
                    <div class="table-cell-secondary">RT {{ $p->warga->rt }}</div>
                  </div>
                </div>
              </td>
              <td><span class="badge badge--info">{{ $p->kategori_label }}</span></td>
              <td style="max-width:240px">
                <div class="table-cell-primary truncate">{{ $p->judul }}</div>
                <div class="table-cell-secondary truncate">{{ Str::limit($p->deskripsi, 60) }}</div>
              </td>
              <td style="white-space:nowrap;color:var(--color-text-secondary);font-size:var(--text-xs)">
                {{ $p->created_at->translatedFormat('d M Y') }}<br>
                {{ $p->created_at->translatedFormat('H:i') }}
              </td>
              <td><x-status-badge :status="$p->status" model="pengaduan" /></td>
              <td>
                <div style="display:flex;gap:var(--space-1)">
                  <a href="{{ route('pengaduan.show', $p) }}" class="btn btn--secondary btn--sm">Detail</a>
                  @if($p->status === 'baru')
                    <a href="{{ route('pengaduan.tanggapi', $p) }}" class="btn btn--primary btn--sm">Tanggapi</a>
                  @endif
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6">
                <x-empty-state icon="🎉" title="Tidak ada pengaduan" desc="Semua pengaduan sudah ditangani." />
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

</div>
@endsection
