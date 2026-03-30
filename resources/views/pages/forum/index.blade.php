@extends('layouts.app')
@section('page-title', 'Forum Warga')

@section('content')
<div class="page">

  <div class="page__header">
    <div class="page__meta">
      <h1 class="page__title">Forum Warga</h1>
      <p class="page__desc">Diskusi dan pengumuman resmi komunitas RW {{ auth()->user()->rw?->nomor }}.</p>
    </div>
    <div class="page__actions">
      @can('pengurus-rw')
        <button class="btn btn--secondary" onclick="openModal('buat-pengumuman')">📢 Pengumuman</button>
      @endcan
      <button class="btn btn--primary" onclick="openModal('buat-diskusi')">+ Diskusi Baru</button>
    </div>
  </div>

  {{-- Filter tabs --}}
  <div style="display:flex;align-items:center;gap:0;margin-bottom:20px;border-bottom:2px solid var(--color-border)">
    @foreach([''=>'Semua','diskusi'=>'Diskusi','pengumuman'=>'Pengumuman'] as $v => $l)
      <a href="{{ route('forum.index', array_merge(request()->except('tipe'), $v ? ['tipe'=>$v] : [])) }}"
         style="
           padding:10px 18px;font-size:var(--text-sm);font-weight:600;
           text-decoration:none;border-bottom:2px solid transparent;margin-bottom:-2px;
           transition:all 120ms;
           {{ request('tipe','')===$v ? 'border-bottom-color:var(--color-brand);color:var(--color-brand)' : 'color:var(--color-text-secondary)' }}
         ">{{ $l }}</a>
    @endforeach

    <div style="flex:1"></div>

    {{-- Kategori filter --}}
    <form method="GET" style="margin-bottom:-2px">
      <input type="hidden" name="tipe" value="{{ request('tipe') }}">
      <select name="kategori" class="form-control" style="width:150px;font-size:var(--text-sm)" onchange="this.form.submit()">
        <option value="">Semua Kategori</option>
        @foreach(\App\Models\ForumTopik::KATEGORI as $k => $cfg)
          <option value="{{ $k }}" @selected(request('kategori')===$k)>{{ $cfg['label'] }}</option>
        @endforeach
      </select>
    </form>
  </div>

  {{-- Topic list --}}
  @if($topik->isEmpty())
    <div class="card">
      <div class="empty-state">
        <div class="empty-state__icon">💬</div>
        <div class="empty-state__title">Forum masih sepi</div>
        <p class="empty-state__desc">Jadilah yang pertama memulai diskusi di forum warga.</p>
        <button class="btn btn--primary" onclick="openModal('buat-diskusi')" style="margin-top:16px">+ Mulai Diskusi</button>
      </div>
    </div>
  @else
    <div style="display:flex;flex-direction:column;gap:2px">
      @foreach($topik as $t)
        @php $kc = $t->kategori_config; @endphp
        <a href="{{ route('forum.show', $t) }}" style="
          display:flex;align-items:center;gap:14px;
          padding:14px 16px;
          background:var(--color-surface);
          border:1px solid var(--color-border);
          border-radius:var(--radius-md);
          text-decoration:none;
          margin-bottom:2px;
          transition:all 120ms;
          {{ $t->is_pinned ? 'border-left:3px solid var(--color-brand)' : '' }}
        "
        onmouseenter="this.style.background='var(--prim-blue-50)';this.style.borderColor='var(--prim-blue-100)'"
        onmouseleave="this.style.background='var(--color-surface)';this.style.borderColor='var(--color-border)'">

          {{-- Icon --}}
          <div style="
            width:42px;height:42px;border-radius:var(--radius-md);flex-shrink:0;
            display:flex;align-items:center;justify-content:center;font-size:20px;
            background:{{ $t->tipe === 'pengumuman' ? 'var(--prim-blue-50)' : 'var(--color-bg)' }};
          ">
            {{ $t->tipe === 'pengumuman' ? '📢' : '💬' }}
          </div>

          {{-- Content --}}
          <div style="flex:1;min-width:0">
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px;flex-wrap:wrap">
              @if($t->is_pinned)
                <span style="font-size:11px;font-weight:700;color:var(--color-brand)">📌 PINNED</span>
              @endif
              <span class="badge badge--{{ $kc['badge'] }}" style="font-size:10px">{{ $kc['label'] }}</span>
              @if($t->is_locked)
                <span class="badge badge--neutral" style="font-size:10px">🔒 Terkunci</span>
              @endif
            </div>
            <div style="font-weight:700;font-size:var(--text-base);color:var(--color-text-primary);margin-bottom:3px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
              {{ $t->judul }}
            </div>
            <div style="font-size:var(--text-xs);color:var(--color-text-secondary)">
              Oleh {{ $t->getPenulis() }} · {{ $t->created_at->diffForHumans() }}
              @if($t->last_activity_at && $t->last_activity_at->ne($t->created_at))
                · Aktivitas {{ $t->last_activity_at->diffForHumans() }}
              @endif
            </div>
          </div>

          {{-- Stats --}}
          <div style="display:flex;gap:14px;flex-shrink:0;font-size:var(--text-xs);color:var(--color-text-tertiary)">
            <div style="text-align:center">
              <div style="font-weight:700;font-size:15px;color:var(--color-text-secondary)">{{ $t->komentar_count }}</div>
              <div>Komentar</div>
            </div>
            <div style="text-align:center">
              <div style="font-weight:700;font-size:15px;color:var(--color-text-secondary)">{{ number_format($t->views_count) }}</div>
              <div>Dilihat</div>
            </div>
            <div style="text-align:center">
              <div style="font-weight:700;font-size:15px;color:var(--color-text-secondary)">{{ $t->likes_count }}</div>
              <div>Suka</div>
            </div>
          </div>
        </a>
      @endforeach
    </div>

    <div style="margin-top:16px;display:flex;justify-content:center">
      {{ $topik->links('vendor.pagination.simple') }}
    </div>
  @endif

</div>

{{-- Modal buat diskusi --}}
<div id="modal-buat-diskusi" class="modal-backdrop" style="display:none">
  <div class="modal modal--lg">
    <div class="modal__header">
      <h2 class="modal__title">Buat Diskusi Baru</h2>
      <button class="modal__close" onclick="closeModal('buat-diskusi')">✕</button>
    </div>
    <form method="POST" action="{{ route('forum.store') }}">
      @csrf
      <input type="hidden" name="tipe" value="diskusi">
      <div class="modal__body">
        @include('pages.forum._form', ['tipe' => 'diskusi'])
      </div>
      <div class="modal__footer">
        <button type="button" class="btn btn--ghost" onclick="closeModal('buat-diskusi')">Batal</button>
        <button type="submit" class="btn btn--primary">Posting Diskusi</button>
      </div>
    </form>
  </div>
</div>

{{-- Modal buat pengumuman (pengurus saja) --}}
@can('pengurus-rw')
<div id="modal-buat-pengumuman" class="modal-backdrop" style="display:none">
  <div class="modal modal--lg">
    <div class="modal__header">
      <h2 class="modal__title">Buat Pengumuman Resmi</h2>
      <button class="modal__close" onclick="closeModal('buat-pengumuman')">✕</button>
    </div>
    <form method="POST" action="{{ route('forum.store') }}">
      @csrf
      <input type="hidden" name="tipe" value="pengumuman">
      <div class="modal__body">
        <div class="alert alert--info" style="margin-bottom:16px">
          📢 Pengumuman resmi akan tampil di bagian atas forum dan warga akan diberitahu.
        </div>
        @include('pages.forum._form', ['tipe' => 'pengumuman'])
      </div>
      <div class="modal__footer">
        <button type="button" class="btn btn--ghost" onclick="closeModal('buat-pengumuman')">Batal</button>
        <button type="submit" class="btn btn--primary">Terbitkan Pengumuman</button>
      </div>
    </form>
  </div>
</div>
@endcan

@push('scripts')
<script>
function openModal(id)  { document.getElementById('modal-buat-'+id).style.display='flex'; }
function closeModal(id) { document.getElementById('modal-buat-'+id).style.display='none'; }
</script>
@endpush
@endsection
