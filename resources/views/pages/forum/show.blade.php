@extends('layouts.app')
@section('page-title', $forum->judul)

@section('content')
<div class="page" style="max-width:880px">

  <div class="page__header">
    <div class="page__meta">
      <h1 class="page__title">{{ $forum->judul }}</h1>
      <div style="display:flex;gap:8px;margin-top:6px;align-items:center">
        @php $kc = $forum->kategori_config; @endphp
        <span class="badge badge--{{ $kc['badge'] }}">{{ $kc['label'] }}</span>
        @if($forum->tipe === 'pengumuman') <span class="badge badge--info">📢 Pengumuman Resmi</span> @endif
        @if($forum->is_pinned) <span style="font-size:12px">📌 Disematkan</span> @endif
        @if($forum->is_locked) <span class="badge badge--neutral">🔒 Terkunci</span> @endif
      </div>
    </div>
    <div class="page__actions">
      <a href="{{ route('forum.index') }}" class="btn btn--ghost">← Kembali</a>
      @can('update', $forum)
        <button class="btn btn--secondary" onclick="document.getElementById('edit-modal').style.display='flex'">Edit</button>
      @endcan
    </div>
  </div>

  {{-- Forum Post --}}
  <div class="card" style="margin-bottom:24px">
    <div class="card__body" style="padding:24px">
      <div style="display:flex;gap:14px;margin-bottom:18px">
        <div style="width:48px;height:48px;border-radius:50%;background:var(--color-brand);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:18px;flex-shrink:0">
          {{ strtoupper(substr($forum->user->name, 0, 2)) }}
        </div>
        <div>
          <div style="font-weight:700;font-size:var(--text-base)">{{ $forum->user->name }}</div>
          <div style="font-size:var(--text-xs);color:var(--color-text-secondary);margin-top:2px">
            {{ $forum->created_at->translatedFormat('d F Y, H:i') }} · RT {{ $forum->user->warga?->rt?->nomor ?? '—' }}
          </div>
        </div>
      </div>

      <div style="font-size:var(--text-md);line-height:1.8;color:var(--color-text-primary);white-space:pre-line">
        {{ $forum->isi }}
      </div>

      <div style="display:flex;align-items:center;gap:16px;margin-top:24px;padding-top:16px;border-top:1px solid var(--color-border)">
        <button class="like-btn" data-id="{{ $forum->id }}" style="display:flex;align-items:center;gap:6px;background:none;border:none;cursor:pointer;color:var(--color-text-secondary);font-weight:600;font-size:var(--text-sm)">
          👍 <span class="like-count">{{ $forum->likes_count }}</span> Suka
        </button>
        <span style="font-size:var(--text-sm);color:var(--color-text-tertiary)">👁 {{ number_format($forum->views_count) }} kali dilihat</span>
      </div>
    </div>
  </div>

  {{-- Comments --}}
  <div id="comments-section">
    <h3 style="font-family:var(--font-display);font-size:var(--text-lg);font-weight:700;margin-bottom:16px">
      {{ $forum->komentar_count }} Komentar
    </h3>

    @foreach($forum->komentar as $k)
    <div id="komentar-{{ $k->id }}" style="display:flex;gap:12px;margin-bottom:16px;background:var(--color-surface);border:1px solid var(--color-border);border-radius:var(--radius-lg);padding:16px">
      <div style="width:32px;height:32px;border-radius:50%;background:var(--prim-gray-500);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:12px;flex-shrink:0">
        {{ strtoupper(substr($k->user->name, 0, 2)) }}
      </div>
      <div style="flex:1">
        <div style="display:flex;justify-content:space-between;margin-bottom:6px">
          <span style="font-weight:700;font-size:var(--text-sm)">{{ $k->user->name }} @if($k->user_id===$forum->user_id)<span class="badge badge--info" style="font-size:9px">Otor</span>@endif</span>
          <span style="font-size:var(--text-xs);color:var(--color-text-tertiary)">{{ $k->created_at->diffForHumans() }}</span>
        </div>
        <div style="font-size:var(--text-sm);line-height:1.6;color:var(--color-text-primary);white-space:pre-line">
          {{ $k->konten }}
        </div>
      </div>
    </div>
    @endforeach

    @if($forum->is_locked)
      <div class="alert alert--neutral" style="text-align:center">
        🔒 Topik ini telah dikunci dan tidak menerima komentar baru.
      </div>
    @else
      <div class="card" style="margin-top:20px">
        <div class="card__body">
          <form method="POST" action="{{ route('forum.komentar.store', $forum) }}">
            @csrf
            <div class="form-group">
              <label class="form-label">Tulis Komentar</label>
              <textarea name="konten" class="form-control" rows="3" placeholder="Sampaikan pendapat Anda..."></textarea>
            </div>
            <div style="display:flex;justify-content:flex-end">
              <button type="submit" class="btn btn--primary">Kirim Komentar</button>
            </div>
          </form>
        </div>
      </div>
    @endif
  </div>

</div>

{{-- Edit Modal --}}
@can('update', $forum)
<div id="edit-modal" class="modal-backdrop" style="display:none">
  <div class="modal modal--lg">
    <div class="modal__header">
      <h2 class="modal__title">Edit Topik</h2>
      <button class="modal__close" onclick="document.getElementById('edit-modal').style.display='none'">✕</button>
    </div>
    <form method="POST" action="{{ route('forum.update', $forum) }}">
      @csrf @method('PUT')
      <div class="modal__body">
        @include('pages.forum._form', ['topik' => $forum])
      </div>
      <div class="modal__footer">
        <button type="button" class="btn btn--ghost" onclick="document.getElementById('edit-modal').style.display='none'">Batal</button>
        <button type="submit" class="btn btn--primary">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>
@endcan

@push('scripts')
<script>
document.querySelectorAll('.like-btn').forEach(btn => {
  btn.addEventListener('click', async function() {
    const id  = this.dataset.id;
    const res = await fetch(`/forum/${id}/like`, {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 'Accept': 'application/json' }
    });
    const data = await res.json();
    this.querySelector('.like-count').textContent = data.count;
    this.style.color = data.action === 'liked' ? 'var(--color-brand)' : 'var(--color-text-secondary)';
  });
});
</script>
@endpush
@endsection
