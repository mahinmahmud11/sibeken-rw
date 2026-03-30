@extends('layouts.app')
@section('page-title', 'Agenda & Kegiatan')

@section('content')
<div class="page">

  <div class="page__header">
    <div class="page__meta">
      <h1 class="page__title">Agenda & Kegiatan</h1>
      <p class="page__desc">Jadwal kegiatan RW {{ auth()->user()->rw?->nomor }} — kerja bakti, rapat, arisan, dan lainnya.</p>
    </div>
    @can('pengurus-rw')
      <a href="{{ route('agenda.create') }}" class="btn btn--primary">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Buat Kegiatan
      </a>
    @endcan
  </div>

  {{-- Upcoming banner --}}
  @if($upcoming->isNotEmpty())
    <div style="background:linear-gradient(135deg,var(--prim-blue-700),var(--prim-teal-600));border-radius:var(--radius-xl);padding:20px 24px;margin-bottom:20px;color:#fff">
      <div style="font-size:var(--text-xs);font-weight:700;text-transform:uppercase;letter-spacing:.08em;opacity:.7;margin-bottom:12px">
        📅 Mendatang
      </div>
      <div style="display:flex;gap:12px;overflow-x:auto;padding-bottom:4px">
        @foreach($upcoming as $u)
          @php $kc = $u->kategori_config; @endphp
          <a href="{{ route('agenda.show', $u) }}" style="
            flex-shrink:0;width:200px;
            background:rgba(255,255,255,.12);
            border:1px solid rgba(255,255,255,.2);
            border-radius:var(--radius-lg);
            padding:14px;
            text-decoration:none;color:#fff;
            transition:background 150ms;
          " onmouseenter="this.style.background='rgba(255,255,255,.2)'"
             onmouseleave="this.style.background='rgba(255,255,255,.12)'">
            <div style="font-size:22px;margin-bottom:6px">{{ $kc['icon'] }}</div>
            <div style="font-weight:700;font-size:var(--text-sm);margin-bottom:4px;line-height:1.3">{{ Str::limit($u->judul, 40) }}</div>
            <div style="font-size:var(--text-xs);opacity:.8">{{ $u->tanggal_mulai->translatedFormat('D, d M · H:i') }}</div>
            @if($u->lokasi)
              <div style="font-size:var(--text-xs);opacity:.7;margin-top:3px">📍 {{ Str::limit($u->lokasi, 30) }}</div>
            @endif
          </a>
        @endforeach
      </div>
    </div>
  @endif

  {{-- Filter --}}
  <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:16px">
    <select name="kategori" class="form-control" style="width:180px" onchange="this.form.submit()">
      <option value="">Semua Kategori</option>
      @foreach(\App\Models\Agenda::KATEGORI as $k => $cfg)
        <option value="{{ $k }}" @selected(request('kategori')===$k)>{{ $cfg['icon'] }} {{ $cfg['label'] }}</option>
      @endforeach
    </select>
    <select name="status" class="form-control" style="width:160px" onchange="this.form.submit()">
      <option value="">Aktif & Mendatang</option>
      <option value="draft"     @selected(request('status')==='draft')>Draft</option>
      <option value="published" @selected(request('status')==='published')>Terpublikasi</option>
      <option value="selesai"   @selected(request('status')==='selesai')>Selesai</option>
    </select>
    @if(request()->hasAny(['kategori','status']))
      <a href="{{ route('agenda.index') }}" class="btn btn--ghost btn--sm">✕ Reset</a>
    @endif
  </form>

  {{-- Grid agenda --}}
  @if($agenda->isEmpty())
    <div class="card">
      <div class="empty-state">
        <div class="empty-state__icon">📅</div>
        <div class="empty-state__title">Belum ada agenda</div>
        <p class="empty-state__desc">Buat jadwal kegiatan untuk warga RW.</p>
        @can('pengurus-rw')
          <a href="{{ route('agenda.create') }}" class="btn btn--primary" style="margin-top:16px">+ Buat Kegiatan</a>
        @endcan
      </div>
    </div>
  @else
    <div class="grid grid-cols-2" style="gap:14px">
      @foreach($agenda as $a)
        @php
          $kc = $a->kategori_config;
          $sc = $a->status_config;
          $isMendatang = $a->tanggal_mulai->isFuture() && $a->status === 'published';
        @endphp
        <div style="
          background:var(--color-surface);
          border:1px solid {{ $isMendatang ? 'var(--color-brand)' : 'var(--color-border)' }};
          border-radius:var(--radius-lg);
          overflow:hidden;
          transition:box-shadow 150ms, transform 150ms;
        "
        onmouseenter="this.style.boxShadow='var(--shadow-sm)';this.style.transform='translateY(-1px)'"
        onmouseleave="this.style.boxShadow='';this.style.transform=''">

          {{-- Color stripe --}}
          <div style="height:5px;background:linear-gradient(90deg,{{ 'var(--prim-blue-600)' }},{{ 'var(--prim-teal-600)' }})"></div>

          <div style="padding:16px 18px">
            {{-- Badges --}}
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:10px;flex-wrap:wrap">
              <span class="badge badge--{{ $kc['badge'] }}">{{ $kc['icon'] }} {{ $kc['label'] }}</span>
              <span class="badge badge--{{ $sc['badge'] }}">{{ $sc['label'] }}</span>
              @if($a->is_wajib_hadir)
                <span class="badge badge--danger">⚠ Wajib Hadir</span>
              @endif
              @if($isMendatang)
                <span class="badge badge--info">Mendatang</span>
              @endif
            </div>

            <a href="{{ route('agenda.show', $a) }}"
               style="font-family:var(--font-display);font-size:var(--text-md);font-weight:700;color:var(--color-text-primary);text-decoration:none;display:block;margin-bottom:10px;line-height:1.4">
              {{ $a->judul }}
            </a>

            {{-- Datetime --}}
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:12px">
              <div style="background:var(--color-bg);border-radius:var(--radius-md);padding:8px 10px;font-size:var(--text-xs)">
                <div style="color:var(--color-text-secondary);margin-bottom:2px">Mulai</div>
                <div style="font-weight:600">{{ $a->tanggal_mulai->translatedFormat('D, d M Y') }}</div>
                <div style="color:var(--color-brand)">{{ $a->tanggal_mulai->format('H:i') }} WIB</div>
              </div>
              <div style="background:var(--color-bg);border-radius:var(--radius-md);padding:8px 10px;font-size:var(--text-xs)">
                <div style="color:var(--color-text-secondary);margin-bottom:2px">Selesai</div>
                <div style="font-weight:600">{{ $a->tanggal_selesai->translatedFormat('D, d M Y') }}</div>
                <div style="color:var(--color-text-secondary)">{{ $a->tanggal_selesai->format('H:i') }} WIB</div>
              </div>
            </div>

            {{-- Lokasi + target --}}
            <div style="display:flex;justify-content:space-between;align-items:center;font-size:var(--text-xs);color:var(--color-text-secondary)">
              <div>
                @if($a->lokasi) 📍 {{ Str::limit($a->lokasi, 35) }} @endif
              </div>
              <div>
                👥 {{ $a->rt ? 'RT '.$a->rt->nomor : 'Semua RT' }}
              </div>
            </div>

            {{-- Action --}}
            <div style="display:flex;gap:6px;margin-top:12px;padding-top:12px;border-top:1px solid var(--color-border)">
              <a href="{{ route('agenda.show', $a) }}" class="btn btn--secondary btn--sm" style="flex:1;justify-content:center">Detail</a>
              @can('pengurus-rw')
                @if($a->status === 'draft')
                  <form method="POST" action="{{ route('agenda.publish', $a) }}" style="flex:1">
                    @csrf
                    <button type="submit" class="btn btn--primary btn--sm w-full">Publikasi</button>
                  </form>
                @elseif($a->status === 'published')
                  <a href="{{ route('agenda.edit', $a) }}" class="btn btn--ghost btn--sm">Edit</a>
                @endif
              @endcan
            </div>
          </div>
        </div>
      @endforeach
    </div>

    <div style="margin-top:20px;display:flex;justify-content:center">
      {{ $agenda->links('vendor.pagination.simple') }}
    </div>
  @endif

</div>
@endsection
