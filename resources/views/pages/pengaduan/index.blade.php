@extends('layouts.app')
@section('page-title', 'Pengaduan & Aspirasi')

@section('content')
<div class="page">

  <div class="page__header">
    <div class="page__meta">
      <h1 class="page__title">Pengaduan & Aspirasi</h1>
      <p class="page__desc">Saluran resmi pengaduan dan aspirasi warga RW {{ auth()->user()->rw?->nomor }}.</p>
    </div>
    <div class="page__actions">
      <a href="{{ route('pengaduan.create') }}" class="btn btn--primary">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Buat Pengaduan
      </a>
    </div>
  </div>

  {{-- Stat strip (clickable filter) --}}
  <div class="grid grid-cols-4" style="gap:12px;margin-bottom:20px">
    @foreach([
      ['Semua',           $stats->total,   '#212121',              null,              null],
      ['Baru',            $stats->baru,    'var(--color-warning)', 'status', 'baru'],
      ['Ditindaklanjuti', $stats->proses,  'var(--color-info)',    'status', 'ditindaklanjuti'],
      ['Selesai',         $stats->selesai, 'var(--color-success)', 'status', 'selesai'],
    ] as [$label, $val, $color, $param, $pval])
    @php
      $isActive = $param ? request($param) === $pval : !request()->hasAny(['status','kategori','tipe']);
      $href = $param ? route('pengaduan.index', [$param => $pval]) : route('pengaduan.index');
    @endphp
    <a href="{{ $href }}" style="
      background:var(--color-surface);
      border:1.5px solid {{ $isActive ? $color : 'var(--color-border)' }};
      border-radius:var(--radius-lg);padding:16px 18px;
      text-decoration:none;display:block;
      transition:all 150ms;
      {{ $isActive ? 'box-shadow:0 2px 8px rgba(0,0,0,0.08)' : '' }}
    ">
      <div style="font-size:var(--text-xs);font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:var(--color-text-secondary);margin-bottom:6px">{{ $label }}</div>
      <div style="font-family:var(--font-display);font-size:28px;font-weight:700;color:{{ $color }}">{{ number_format($val) }}</div>
    </a>
    @endforeach
  </div>

  {{-- Filter bar --}}
  <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;margin-bottom:20px">
    <div style="display:flex;align-items:center;gap:8px;background:var(--color-surface);border:1px solid var(--color-border-strong);border-radius:var(--radius-md);padding:8px 14px;flex:1;min-width:220px;max-width:400px">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--color-text-tertiary)" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari pengaduan..."
        style="border:none;background:transparent;font-size:var(--text-sm);color:var(--color-text-primary);outline:none;width:100%;font-family:var(--font-body)">
    </div>

    {{-- Tipe toggle --}}
    <div style="display:flex;background:var(--color-surface);border:1px solid var(--color-border-strong);border-radius:var(--radius-md);overflow:hidden">
      @foreach([''=>'Semua','pengaduan'=>'Pengaduan','aspirasi'=>'Aspirasi'] as $v => $l)
        <a href="{{ route('pengaduan.index', array_merge(request()->except('tipe'), $v ? ['tipe'=>$v] : [])) }}"
           style="padding:8px 14px;font-size:var(--text-sm);font-weight:500;text-decoration:none;transition:all 120ms;
                  {{ request('tipe', '') === $v ? 'background:var(--color-brand);color:#fff' : 'color:var(--color-text-secondary)' }}">
          {{ $l }}
        </a>
      @endforeach
    </div>

    {{-- Kategori --}}
    <select name="kategori" class="form-control" style="width:160px" onchange="this.form.submit()">
      <option value="">Semua Kategori</option>
      @foreach(\App\Models\Pengaduan::KATEGORI as $k => $cfg)
        <option value="{{ $k }}" @selected(request('kategori')===$k)>{{ $cfg['icon'] }} {{ $cfg['label'] }}</option>
      @endforeach
    </select>

    @if(request()->hasAny(['q','kategori','status','tipe']))
      <a href="{{ route('pengaduan.index') }}" class="btn btn--ghost btn--sm">✕ Reset</a>
    @endif
  </form>

  {{-- Card grid --}}
  @if($pengaduan->isEmpty())
    <div class="card">
      <div class="empty-state">
        <div class="empty-state__icon">📢</div>
        <div class="empty-state__title">Belum ada pengaduan</div>
        <p class="empty-state__desc">Jadilah yang pertama menyampaikan pengaduan atau aspirasi untuk kemajuan lingkungan.</p>
        <a href="{{ route('pengaduan.create') }}" class="btn btn--primary" style="margin-top:16px">+ Buat Pengaduan</a>
      </div>
    </div>
  @else
    <div style="display:flex;flex-direction:column;gap:12px">
      @foreach($pengaduan as $p)
        @php
          $katCfg    = $p->kategori_config;
          $statusCfg = $p->status_config;
        @endphp
        <div style="
          background:var(--color-surface);
          border:1px solid var(--color-border);
          border-left:4px solid {{ $katCfg['color'] }};
          border-radius:var(--radius-lg);
          padding:18px 20px;
          transition:box-shadow 150ms, transform 150ms;
        "
        onmouseenter="this.style.boxShadow='var(--shadow-sm)';this.style.transform='translateY(-1px)'"
        onmouseleave="this.style.boxShadow='';this.style.transform=''">

          {{-- Header --}}
          <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:10px">
            <div style="flex:1;min-width:0">
              {{-- Badges --}}
              <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px;flex-wrap:wrap">
                <span class="badge badge--{{ $katCfg['badge'] }}">{{ $katCfg['icon'] }} {{ $katCfg['label'] }}</span>
                @if($p->tipe === 'aspirasi')
                  <span class="badge badge--info">💡 Aspirasi</span>
                @endif
                <span class="badge badge--{{ $statusCfg['badge'] }} badge--dot">{{ $statusCfg['label'] }}</span>
                @if($p->is_anonim)
                  <span class="badge badge--neutral">🔒 Anonim</span>
                @endif
              </div>

              {{-- Judul --}}
              <a href="{{ route('pengaduan.show', $p) }}"
                 style="font-family:var(--font-display);font-size:var(--text-md);font-weight:700;color:var(--color-text-primary);text-decoration:none;line-height:1.4;display:block;margin-bottom:4px">
                {{ $p->judul }}
              </a>

              {{-- Meta --}}
              <div style="display:flex;align-items:center;gap:12px;font-size:var(--text-xs);color:var(--color-text-secondary);flex-wrap:wrap">
                <span>
                  Oleh: <strong>{{ $p->getPelapor() }}</strong>
                  @if(!$p->is_anonim) · RT {{ $p->warga?->rt?->nomor }} @endif
                </span>
                @if($p->lokasi)
                  <span>📍 {{ $p->lokasi }}</span>
                @endif
                <span>{{ $p->created_at->diffForHumans() }}</span>
                @if($p->selesai_at)
                  <span style="color:var(--color-success)">✓ Selesai dalam {{ $p->durasi_penyelesaian }}</span>
                @endif
              </div>
            </div>

            {{-- Aksi --}}
            <div style="display:flex;gap:6px;flex-shrink:0">
              <a href="{{ route('pengaduan.show', $p) }}" class="btn btn--secondary btn--sm">Detail</a>
              @can('updateStatus', $p)
                @if($p->status !== 'selesai')
                  <a href="{{ route('pengaduan.show', $p) }}#form-tanggapi" class="btn btn--primary btn--sm">Tanggapi</a>
                @endif
              @endcan
            </div>
          </div>

          {{-- Deskripsi singkat --}}
          <p style="font-size:var(--text-sm);color:var(--color-text-secondary);line-height:1.6;margin-bottom:12px">
            {{ Str::limit($p->deskripsi, 180) }}
          </p>

          {{-- Footer: stats + lampiran indicator --}}
          <div style="display:flex;align-items:center;gap:16px;font-size:var(--text-xs);color:var(--color-text-tertiary);border-top:1px solid var(--color-border);padding-top:10px">
            <span style="display:flex;align-items:center;gap:4px">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
              {{ $p->tanggapan->count() }} tanggapan
            </span>
            <span style="display:flex;align-items:center;gap:4px">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
              {{ number_format($p->views_count) }} dilihat
            </span>
            <button
              class="like-btn"
              data-id="{{ $p->id }}"
              data-count="{{ $p->likes_count }}"
              style="display:flex;align-items:center;gap:4px;background:none;border:none;cursor:pointer;color:var(--color-text-tertiary);font-size:var(--text-xs);padding:0;transition:color 150ms"
              aria-label="Dukung pengaduan ini">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3H14z"/><path d="M7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3"/></svg>
              <span class="like-count">{{ $p->likes_count }}</span> dukung
            </button>
            @if(count($p->lampiran ?? []) > 0)
              <span>📎 {{ count($p->lampiran) }} lampiran</span>
            @endif
            @if($p->ditanganiOleh)
              <span>⚙️ Ditangani: {{ $p->ditanganiOleh->name }}</span>
            @endif
          </div>
        </div>
      @endforeach
    </div>

    {{-- Paginasi --}}
    <div style="display:flex;justify-content:center;margin-top:24px">
      {{ $pengaduan->links('vendor.pagination.simple') }}
    </div>
  @endif

</div>
@endsection

@push('scripts')
<script>
// Like button AJAX
document.querySelectorAll('.like-btn').forEach(btn => {
  btn.addEventListener('click', async function() {
    const id  = this.dataset.id;
    const res = await fetch(`/pengaduan/${id}/like`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
        'Accept': 'application/json',
      }
    });
    const data = await res.json();
    this.querySelector('.like-count').textContent = data.count;
    this.style.color = data.action === 'liked'
      ? 'var(--color-brand)'
      : 'var(--color-text-tertiary)';
  });
});
</script>
@endpush
