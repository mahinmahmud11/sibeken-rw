@extends('layouts.app')
@section('page-title', 'Detail Pengaduan')

@section('content')
<div class="page" style="max-width:920px">

  <div class="page__header">
    <div class="page__meta">
      <h1 class="page__title">Detail Pengaduan</h1>
    </div>
    <div class="page__actions">
      <a href="{{ route('pengaduan.index') }}" class="btn btn--ghost">← Kembali</a>
      @can('delete', $pengaduan)
        @if($pengaduan->status === 'baru')
          <form method="POST" action="{{ route('pengaduan.destroy', $pengaduan) }}"
            onsubmit="return confirm('Hapus pengaduan ini?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn--danger btn--sm">Hapus</button>
          </form>
        @endif
      @endcan
    </div>
  </div>

  <div class="grid" style="grid-template-columns:1fr 300px;gap:16px">

    {{-- Konten utama --}}
    <div>

      {{-- Konten pengaduan --}}
      <div class="card" style="margin-bottom:16px">
        @php $katCfg = $pengaduan->kategori_config; $stCfg = $pengaduan->status_config; @endphp
        <div style="border-left:5px solid {{ $katCfg['color'] }};padding:20px 22px">

          {{-- Badges --}}
          <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:12px">
            <span class="badge badge--{{ $katCfg['badge'] }}">{{ $katCfg['icon'] }} {{ $katCfg['label'] }}</span>
            @if($pengaduan->tipe === 'aspirasi')
              <span class="badge badge--info">💡 Aspirasi</span>
            @endif
            <span class="badge badge--{{ $stCfg['badge'] }} badge--dot">{{ $stCfg['label'] }}</span>
            @if($pengaduan->is_anonim)
              <span class="badge badge--neutral">🔒 Anonim</span>
            @endif
          </div>

          {{-- Judul --}}
          <h2 style="font-family:var(--font-display);font-size:var(--text-xl);font-weight:700;line-height:1.4;margin-bottom:10px">
            {{ $pengaduan->judul }}
          </h2>

          {{-- Meta --}}
          <div style="display:flex;align-items:center;gap:14px;font-size:var(--text-xs);color:var(--color-text-secondary);margin-bottom:18px;flex-wrap:wrap">
            <span>Oleh: <strong>{{ $pengaduan->getPelapor() }}</strong>
              @if(!$pengaduan->is_anonim) · RT {{ $pengaduan->warga?->rt?->nomor }} @endif
            </span>
            @if($pengaduan->lokasi)
              <span>📍 {{ $pengaduan->lokasi }}</span>
            @endif
            <span>{{ $pengaduan->created_at->translatedFormat('d F Y, H:i') }}</span>
            <span>👁 {{ number_format($pengaduan->views_count) }}</span>
            <span>👍 {{ $pengaduan->likes_count }}</span>
          </div>

          {{-- Deskripsi --}}
          <div style="font-size:var(--text-base);line-height:1.8;color:var(--color-text-primary);white-space:pre-line">{{ $pengaduan->deskripsi }}</div>

          {{-- Lampiran --}}
          @if(count($pengaduan->lampiran ?? []) > 0)
            <div style="margin-top:18px;padding-top:16px;border-top:1px solid var(--color-border)">
              <div style="font-size:var(--text-xs);font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:var(--color-text-secondary);margin-bottom:10px">
                Lampiran ({{ count($pengaduan->lampiran) }})
              </div>
              <div style="display:flex;flex-wrap:wrap;gap:10px">
                @foreach($pengaduan->lampiran as $i => $path)
                  @php $ext = pathinfo($path, PATHINFO_EXTENSION); @endphp
                  @if(in_array(strtolower($ext), ['jpg','jpeg','png']))
                    <a href="{{ route('media.serve', ['path' => base64_encode($path)]) }}"
                       target="_blank" style="display:block;width:120px;height:90px;border-radius:var(--radius-md);overflow:hidden;border:1px solid var(--color-border)">
                      <img src="{{ route('media.serve', ['path' => base64_encode($path)]) }}"
                           alt="Lampiran {{ $i+1 }}"
                           style="width:100%;height:100%;object-fit:cover">
                    </a>
                  @else
                    <a href="{{ route('media.serve', ['path' => base64_encode($path)]) }}"
                       target="_blank"
                       class="btn btn--secondary btn--sm">
                      🎥 Video {{ $i+1 }}
                    </a>
                  @endif
                @endforeach
              </div>
            </div>
          @endif
        </div>
      </div>

      {{-- Thread tanggapan --}}
      <div id="thread-tanggapan">

        @if($pengaduan->tanggapan->isNotEmpty())
          <div style="font-size:var(--text-xs);font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:var(--color-text-secondary);margin-bottom:12px">
            {{ $pengaduan->tanggapan->count() }} Tanggapan
          </div>

          @foreach($pengaduan->tanggapan as $t)
            <div id="tanggapan-{{ $t->id }}" style="
              display:flex;gap:12px;margin-bottom:12px;
              {{ $t->is_official ? 'background:var(--prim-blue-50);border:1px solid var(--prim-blue-100);border-radius:var(--radius-lg);padding:16px;border-left:4px solid var(--color-brand)' : '' }}
            ">
              {{-- Avatar --}}
              <div style="
                width:36px;height:36px;border-radius:50%;flex-shrink:0;
                background:{{ $t->is_official ? 'var(--color-brand)' : 'var(--prim-gray-400)' }};
                display:flex;align-items:center;justify-content:center;
                font-family:var(--font-display);font-size:12px;font-weight:700;color:#fff;
                margin-top:2px;
              ">
                {{ strtoupper(substr($t->user->name ?? '?', 0, 2)) }}
              </div>

              <div style="flex:1;min-width:0">
                {{-- Header tanggapan --}}
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;flex-wrap:wrap">
                  <span style="font-weight:700;font-size:var(--text-sm)">{{ $t->user->name }}</span>
                  @if($t->is_official)
                    <span class="badge badge--info" style="font-size:10px;padding:2px 8px">✦ Pengurus RW</span>
                  @endif
                  @if($t->ubah_status)
                    @php $stNew = \App\Models\Pengaduan::STATUS[$t->ubah_status] ?? null @endphp
                    @if($stNew)
                      <span class="badge badge--{{ $stNew['badge'] }}" style="font-size:10px;padding:2px 8px">
                        → {{ $stNew['label'] }}
                      </span>
                    @endif
                  @endif
                  <span style="font-size:var(--text-xs);color:var(--color-text-tertiary)">
                    {{ $t->created_at->diffForHumans() }}
                  </span>
                </div>

                {{-- Isi --}}
                <div style="font-size:var(--text-sm);line-height:1.7;color:var(--color-text-primary);white-space:pre-line">{{ $t->isi }}</div>

                {{-- Lampiran tanggapan --}}
                @if(count($t->lampiran ?? []) > 0)
                  <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:10px">
                    @foreach($t->lampiran as $lp)
                      @php $ext = pathinfo($lp, PATHINFO_EXTENSION); @endphp
                      @if(in_array(strtolower($ext), ['jpg','jpeg','png']))
                        <a href="{{ route('media.serve', ['path' => base64_encode($lp)]) }}" target="_blank"
                           style="display:block;width:80px;height:60px;border-radius:var(--radius-md);overflow:hidden;border:1px solid var(--color-border)">
                          <img src="{{ route('media.serve', ['path' => base64_encode($lp)]) }}"
                               style="width:100%;height:100%;object-fit:cover">
                        </a>
                      @endif
                    @endforeach
                  </div>
                @endif
              </div>
            </div>
          @endforeach
        @else
          <div style="
            text-align:center;padding:32px;
            background:var(--color-surface);border:1px solid var(--color-border);
            border-radius:var(--radius-lg);margin-bottom:16px;
            color:var(--color-text-secondary);font-size:var(--text-sm);
          ">
            💬 Belum ada tanggapan. Jadilah yang pertama merespons.
          </div>
        @endif

      </div>

      {{-- Form tanggapi --}}
      @can('reply', $pengaduan)
        @if($pengaduan->status !== 'ditolak')
        <div class="card" id="form-tanggapi"
             style="{{ session('focus_reply') ? 'border-color:var(--color-brand);box-shadow:0 0 0 3px rgba(21,101,192,0.12)' : '' }}">
          <div class="card__header">
            <div class="card__title">
              {{ auth()->user()->isPengurusRw() ? 'Tanggapan Resmi Pengurus' : 'Tulis Tanggapan' }}
            </div>
          </div>
          <div class="card__body">
            <form method="POST" action="{{ route('pengaduan.tanggapi', $pengaduan) }}"
                  enctype="multipart/form-data" id="form-reply">
              @csrf

              <div class="form-group">
                <label class="form-label form-label--required">Isi Tanggapan</label>
                <textarea name="isi" class="form-control {{ $errors->has('isi') ? 'form-control--error' : '' }}"
                  rows="4" placeholder="Tulis tanggapan Anda di sini..."
                  id="textarea-reply" autofocus="{{ session('focus_reply') ? 'true' : 'false' }}">{{ old('isi') }}</textarea>
                @error('isi')<div class="form-error">{{ $message }}</div>@enderror
                <div style="display:flex;justify-content:flex-end;margin-top:4px">
                  <span id="char-count" style="font-size:var(--text-xs);color:var(--color-text-tertiary)">0 / 2000</span>
                </div>
              </div>

              {{-- Ubah status (pengurus saja) --}}
              @if(auth()->user()->isPengurusRw())
                <div class="form-group">
                  <label class="form-label">Perbarui Status Pengaduan</label>
                  <div style="display:flex;gap:10px;flex-wrap:wrap">
                    @foreach([
                      'ditindaklanjuti' => ['label'=>'Sedang Ditindaklanjuti','badge'=>'info'],
                      'selesai'         => ['label'=>'Tandai Selesai',         'badge'=>'success'],
                      'ditolak'         => ['label'=>'Tolak Pengaduan',        'badge'=>'danger'],
                    ] as $v => $cfg)
                      @if($pengaduan->status !== $v)
                        <label style="
                          display:flex;align-items:center;gap:8px;
                          padding:8px 14px;cursor:pointer;
                          border:1.5px solid var(--color-border-strong);
                          border-radius:var(--radius-md);font-size:var(--text-sm);
                          transition:all 120ms;
                        " class="status-radio-label">
                          <input type="radio" name="ubah_status" value="{{ $v }}"
                            style="accent-color:var(--color-brand)">
                          <span class="badge badge--{{ $cfg['badge'] }}">{{ $cfg['label'] }}</span>
                        </label>
                      @endif
                    @endforeach
                    <label style="display:flex;align-items:center;gap:8px;padding:8px 14px;cursor:pointer;border:1.5px solid var(--color-border-strong);border-radius:var(--radius-md);font-size:var(--text-sm)">
                      <input type="radio" name="ubah_status" value="" checked style="accent-color:var(--color-brand)">
                      <span style="color:var(--color-text-secondary)">Tidak ubah status</span>
                    </label>
                  </div>
                </div>
              @endif

              {{-- Upload lampiran --}}
              <div class="form-group">
                <label class="form-label">Lampiran (opsional)</label>
                <input type="file" name="lampiran[]" class="form-control"
                  accept=".jpg,.jpeg,.png,.pdf" multiple>
                <div class="form-hint">Maks. 3 file · JPG, PNG, PDF · 5MB per file</div>
              </div>

              <div style="display:flex;gap:8px;justify-content:flex-end">
                <button type="reset" class="btn btn--ghost">Reset</button>
                <button type="submit" class="btn btn--primary">Kirim Tanggapan</button>
              </div>
            </form>
          </div>
        </div>
        @endif
      @endcan

    </div>

    {{-- Sidebar --}}
    <div>

      {{-- Info ringkas --}}
      <div class="card" style="margin-bottom:16px">
        <div class="card__header"><div class="card__title">Informasi</div></div>
        <div class="card__body" style="padding:12px 16px">
          @foreach([
            ['ID',      "#PGD-{$pengaduan->id}"],
            ['Tipe',    ucfirst($pengaduan->tipe)],
            ['Kategori', $pengaduan->kategori_config['label']],
            ['Dilaporkan', $pengaduan->created_at->translatedFormat('d M Y')],
            ['Ditangani', $pengaduan->ditanganiOleh?->name ?? '—'],
          ] as [$lbl, $val])
            <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:1px solid var(--color-border);font-size:var(--text-sm)">
              <span style="color:var(--color-text-secondary)">{{ $lbl }}</span>
              <span style="font-weight:600;text-align:right;max-width:160px">{{ $val }}</span>
            </div>
          @endforeach
          @if($pengaduan->selesai_at)
            <div style="display:flex;justify-content:space-between;padding:8px 0;font-size:var(--text-sm)">
              <span style="color:var(--color-text-secondary)">Durasi</span>
              <span style="font-weight:600;color:var(--color-success)">{{ $pengaduan->durasi_penyelesaian }}</span>
            </div>
          @endif
        </div>
      </div>

      {{-- Data pelapor (untuk pengurus) --}}
      @can('updateStatus', $pengaduan)
        @if(!$pengaduan->is_anonim && $pengaduan->warga)
        <div class="card" style="margin-bottom:16px">
          <div class="card__header"><div class="card__title">Pelapor</div></div>
          <div class="card__body" style="padding:14px 16px">
            <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px">
              <div style="width:40px;height:40px;border-radius:50%;background:var(--color-brand);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px;color:#fff;flex-shrink:0">
                {{ strtoupper(substr($pengaduan->warga->nama_lengkap,0,2)) }}
              </div>
              <div>
                <div style="font-weight:700;font-size:var(--text-sm)">{{ $pengaduan->warga->nama_lengkap }}</div>
                <div style="font-size:var(--text-xs);color:var(--color-text-secondary)">RT {{ $pengaduan->warga->rt?->nomor }}</div>
              </div>
            </div>
            <a href="{{ route('warga.show', $pengaduan->warga) }}" class="btn btn--secondary btn--sm w-full">Lihat Profil</a>
          </div>
        </div>
        @endif

        {{-- Quick action selesai --}}
        @if(!in_array($pengaduan->status, ['selesai','ditolak']))
        <div class="card">
          <div class="card__header"><div class="card__title">Aksi Cepat</div></div>
          <div class="card__body">
            <form method="POST" action="{{ route('pengaduan.selesai', $pengaduan) }}">
              @csrf
              <div class="form-group">
                <label class="form-label">Catatan Penutup (opsional)</label>
                <textarea name="catatan" class="form-control" rows="2"
                  placeholder="Jelaskan penyelesaian..."></textarea>
              </div>
              <button type="submit" class="btn btn--success w-full"
                onclick="return confirm('Tandai pengaduan ini sebagai selesai?')">
                ✓ Tandai Selesai
              </button>
            </form>
          </div>
        </div>
        @endif
      @endcan

    </div>
  </div>
</div>

@push('scripts')
<script>
// Character counter
(function() {
  const ta  = document.getElementById('textarea-reply');
  const cnt = document.getElementById('char-count');
  if (!ta || !cnt) return;
  ta.addEventListener('input', () => {
    const n = ta.value.length;
    cnt.textContent = `${n} / 2000`;
    cnt.style.color = n > 1900 ? 'var(--color-danger)' : 'var(--color-text-tertiary)';
  });
})();

// Highlight status radio on select
document.querySelectorAll('.status-radio-label input[type=radio]').forEach(radio => {
  radio.addEventListener('change', () => {
    document.querySelectorAll('.status-radio-label').forEach(l => {
      l.style.borderColor = 'var(--color-border-strong)';
      l.style.background  = '';
    });
    if (radio.checked && radio.value) {
      radio.closest('.status-radio-label').style.borderColor = 'var(--color-brand)';
      radio.closest('.status-radio-label').style.background  = 'var(--prim-blue-50)';
    }
  });
});

// Auto-focus form jika ada session flag
@if(session('focus_reply'))
  document.getElementById('textarea-reply')?.focus();
  document.getElementById('form-tanggapi')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
@endif
</script>
@endpush
@endsection
