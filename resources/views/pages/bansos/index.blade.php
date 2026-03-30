@extends('layouts.app')
@section('page-title', 'Bantuan Sosial')

@section('content')
<div class="page">

  <div class="page__header">
    <div class="page__meta">
      <h1 class="page__title">Bantuan Sosial</h1>
      <p class="page__desc">Kelola verifikasi dan penyaluran bantuan sosial berbasis NIK.</p>
    </div>
    <a href="{{ route('bansos.create') }}" class="btn btn--primary">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      Program Baru
    </a>
  </div>

  {{-- Stats --}}
  <div class="grid grid-cols-4" style="gap:12px;margin-bottom:20px">
    @foreach([
      ['Program Aktif',    $stats->aktif,     'var(--color-success)', '🤝'],
      ['Total Program',    $stats->total,     'var(--color-brand)',   '📋'],
      ['Total Penerima',   $totalPenerima,    'var(--prim-teal-700)','👥'],
      ['Sudah Disalurkan', $totalDisalurkan,  'var(--color-success)', '✅'],
    ] as [$label, $val, $color, $icon])
    <div class="stat-card">
      <div class="stat-card__icon" style="background:{{ $color }}18;font-size:20px">{{ $icon }}</div>
      <div class="stat-card__label">{{ $label }}</div>
      <div class="stat-card__value" style="color:{{ $color }}">{{ number_format($val) }}</div>
    </div>
    @endforeach
  </div>

  {{-- Filter --}}
  <form method="GET" style="display:flex;gap:10px;margin-bottom:16px">
    <select name="status" class="form-control" style="width:160px" onchange="this.form.submit()">
      <option value="">Semua Status</option>
      @foreach(\App\Models\BansosProgram::STATUS as $v => $cfg)
        <option value="{{ $v }}" @selected(request('status')===$v)>{{ $cfg['label'] }}</option>
      @endforeach
    </select>
    <select name="tipe" class="form-control" style="width:140px" onchange="this.form.submit()">
      <option value="">Semua Tipe</option>
      @foreach(\App\Models\BansosProgram::TIPE as $v => $cfg)
        <option value="{{ $v }}" @selected(request('tipe')===$v)>{{ $cfg['icon'] }} {{ $cfg['label'] }}</option>
      @endforeach
    </select>
    @if(request()->hasAny(['status','tipe']))
      <a href="{{ route('bansos.index') }}" class="btn btn--ghost btn--sm">✕ Reset</a>
    @endif
  </form>

  {{-- Program list --}}
  <div style="display:flex;flex-direction:column;gap:12px">
    @forelse($programs as $p)
      @php $sc = $p->status_config; $tc = $p->tipe_config; @endphp
      <div class="card">
        <div style="padding:18px 20px">
          <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:16px">
            <div style="flex:1;min-width:0">
              {{-- Header --}}
              <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px;flex-wrap:wrap">
                <span class="badge badge--{{ $sc['badge'] }} badge--dot">{{ $sc['label'] }}</span>
                <span style="font-size:var(--text-xs);background:var(--color-bg);border:1px solid var(--color-border);border-radius:var(--radius-full);padding:2px 10px;color:var(--color-text-secondary)">
                  {{ $tc['icon'] }} {{ $tc['label'] }}
                </span>
                @if($p->sumber_dana)
                  <span style="font-size:var(--text-xs);color:var(--color-text-tertiary)">Sumber: {{ $p->sumber_dana }}</span>
                @endif
              </div>

              <div style="font-family:var(--font-display);font-size:var(--text-lg);font-weight:700;margin-bottom:4px">
                {{ $p->nama }}
              </div>

              @if($p->deskripsi)
                <p style="font-size:var(--text-sm);color:var(--color-text-secondary);margin-bottom:10px">
                  {{ Str::limit($p->deskripsi, 120) }}
                </p>
              @endif

              {{-- Meta --}}
              <div style="display:flex;gap:16px;font-size:var(--text-xs);color:var(--color-text-secondary);flex-wrap:wrap">
                <span>📅 {{ $p->tanggal_mulai->translatedFormat('d M') }} — {{ $p->tanggal_selesai->translatedFormat('d M Y') }}</span>
                <span>👥 {{ number_format($p->penerima_count) }} penerima
                  @if($p->target_penerima) / {{ number_format($p->target_penerima) }} target @endif
                </span>
                <span>✅ {{ number_format($p->penerima_disalurkan_count) }} disalurkan</span>
                @if($p->nilai_per_penerima)
                  <span>💵 Rp {{ number_format($p->nilai_per_penerima, 0, ',', '.') }} / penerima</span>
                @endif
              </div>
            </div>

            {{-- Progress + Aksi --}}
            <div style="flex-shrink:0;text-align:center;min-width:120px">
              {{-- Progress circle --}}
              @php
                $pct = $p->penerima_count > 0
                  ? round($p->penerima_disalurkan_count / $p->penerima_count * 100)
                  : 0;
                $r   = 28; $circ = round(2 * M_PI * $r, 1);
                $dash = round($pct / 100 * $circ, 1);
              @endphp
              <div style="position:relative;display:inline-block;margin-bottom:10px">
                <svg width="72" height="72" viewBox="0 0 72 72">
                  <circle cx="36" cy="36" r="{{ $r }}" fill="none" stroke="var(--color-border)" stroke-width="6"/>
                  <circle cx="36" cy="36" r="{{ $r }}" fill="none"
                    stroke="{{ $pct >= 100 ? 'var(--color-success)' : 'var(--color-brand)' }}"
                    stroke-width="6"
                    stroke-dasharray="{{ $dash }} {{ $circ }}"
                    stroke-dashoffset="{{ $circ / 4 }}"
                    stroke-linecap="round"/>
                </svg>
                <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-family:var(--font-display);font-size:13px;font-weight:700">
                  {{ $pct }}%
                </div>
              </div>
              <div style="display:flex;flex-direction:column;gap:4px">
                <a href="{{ route('bansos.show', $p) }}" class="btn btn--primary btn--sm">Kelola</a>
                <a href="{{ route('bansos.export', $p) }}" class="btn btn--secondary btn--sm">Export</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    @empty
      <div class="card">
        <div class="empty-state">
          <div class="empty-state__icon">🤝</div>
          <div class="empty-state__title">Belum ada program bantuan</div>
          <p class="empty-state__desc">Buat program bantuan sosial untuk mulai mengelola distribusi bantuan ke warga.</p>
          <a href="{{ route('bansos.create') }}" class="btn btn--primary" style="margin-top:16px">+ Program Baru</a>
        </div>
      </div>
    @endforelse
  </div>

  <div style="margin-top:16px">{{ $programs->links('vendor.pagination.simple') }}</div>

</div>
@endsection
