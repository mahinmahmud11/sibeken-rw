@extends('layouts.app')
@section('page-title', 'Buat Pengaduan')

@section('content')
<div class="page" style="max-width:760px">

  <div class="page__header">
    <div class="page__meta">
      <h1 class="page__title">Buat Pengaduan / Aspirasi</h1>
      <p class="page__desc">Sampaikan permasalahan atau aspirasi Anda secara resmi kepada pengurus RW.</p>
    </div>
    <a href="{{ route('pengaduan.index') }}" class="btn btn--ghost">← Kembali</a>
  </div>

  <form method="POST" action="{{ route('pengaduan.store') }}" enctype="multipart/form-data" id="form-pengaduan">
    @csrf

    {{-- Tipe --}}
    <div class="card" style="margin-bottom:16px">
      <div class="card__header"><div class="card__title">Jenis Laporan</div></div>
      <div class="card__body">
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px">
          @foreach([
            'pengaduan' => ['icon'=>'📢','label'=>'Pengaduan','desc'=>'Masalah yang perlu ditangani'],
            'aspirasi'  => ['icon'=>'💡','label'=>'Aspirasi', 'desc'=>'Ide dan usulan untuk RW'],
            'informasi' => ['icon'=>'ℹ️','label'=>'Informasi','desc'=>'Informasi penting untuk warga'],
          ] as $v => $cfg)
          <label style="display:flex;flex-direction:column;align-items:center;gap:6px;padding:14px 10px;border:1.5px solid var(--color-border-strong);border-radius:var(--radius-lg);cursor:pointer;text-align:center;transition:all 120ms" class="tipe-label">
            <input type="radio" name="tipe" value="{{ $v }}" @checked(old('tipe','pengaduan')===$v) style="position:absolute;opacity:0">
            <span style="font-size:24px">{{ $cfg['icon'] }}</span>
            <span style="font-weight:700;font-size:var(--text-sm)">{{ $cfg['label'] }}</span>
            <span style="font-size:var(--text-xs);color:var(--color-text-secondary)">{{ $cfg['desc'] }}</span>
          </label>
          @endforeach
        </div>
        @error('tipe')<div class="form-error" style="margin-top:8px">{{ $message }}</div>@enderror
      </div>
    </div>

    {{-- Konten --}}
    <div class="card" style="margin-bottom:16px">
      <div class="card__header"><div class="card__title">Detail Laporan</div></div>
      <div class="card__body">

        <div class="grid grid-cols-2" style="gap:14px">
          <div class="form-group">
            <label class="form-label form-label--required">Kategori</label>
            <select name="kategori" class="form-control {{ $errors->has('kategori') ? 'form-control--error' : '' }}">
              <option value="">— Pilih Kategori —</option>
              @foreach(\App\Models\Pengaduan::KATEGORI as $k => $cfg)
                <option value="{{ $k }}" @selected(old('kategori')===$k)>
                  {{ $cfg['icon'] }} {{ $cfg['label'] }}
                </option>
              @endforeach
            </select>
            @error('kategori')<div class="form-error">{{ $message }}</div>@enderror
          </div>

          <div class="form-group">
            <label class="form-label">Lokasi Kejadian</label>
            <input type="text" name="lokasi" class="form-control"
              value="{{ old('lokasi') }}" placeholder="Blok A, RT 003, Jl. Merpati...">
            <div class="form-hint">Opsional — bantu pengurus identifikasi lokasi</div>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label form-label--required">Judul Laporan</label>
          <input type="text" name="judul" id="judul-input" class="form-control {{ $errors->has('judul') ? 'form-control--error' : '' }}"
            value="{{ old('judul') }}"
            placeholder="Ringkasan masalah dalam 1 kalimat singkat dan jelas" maxlength="200">
          <div style="display:flex;justify-content:flex-end;margin-top:4px">
            <span id="judul-count" style="font-size:var(--text-xs);color:var(--color-text-tertiary)">0 / 200</span>
          </div>
          @error('judul')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
          <label class="form-label form-label--required">Deskripsi Lengkap</label>
          <textarea name="deskripsi" id="deskripsi-input" class="form-control {{ $errors->has('deskripsi') ? 'form-control--error' : '' }}"
            rows="6"
            placeholder="Jelaskan secara detail:&#10;• Apa yang terjadi?&#10;• Kapan mulai terjadi?&#10;• Siapa yang terdampak?&#10;• Apa yang sudah dilakukan?">{{ old('deskripsi') }}</textarea>
          <div style="display:flex;justify-content:space-between;margin-top:4px">
            <span class="form-hint">Minimal 20 karakter. Semakin detail semakin mudah ditindaklanjuti.</span>
            <span id="deskripsi-count" style="font-size:var(--text-xs);color:var(--color-text-tertiary)">0 / 5000</span>
          </div>
          @error('deskripsi')<div class="form-error">{{ $message }}</div>@enderror
        </div>

      </div>
    </div>

    {{-- Lampiran --}}
    <div class="card" style="margin-bottom:16px">
      <div class="card__header"><div class="card__title">Lampiran (opsional)</div></div>
      <div class="card__body">
        {{-- Drag & drop zone --}}
        <div id="drop-zone" style="
          border:2px dashed var(--color-border-strong);
          border-radius:var(--radius-lg);
          padding:32px;
          text-align:center;
          cursor:pointer;
          transition:all 150ms;
        "
        onclick="document.getElementById('lampiran-input').click()"
        ondragover="event.preventDefault();this.style.borderColor='var(--color-brand)';this.style.background='var(--prim-blue-50)'"
        ondragleave="this.style.borderColor='var(--color-border-strong)';this.style.background=''"
        ondrop="handleDrop(event)">
          <div style="font-size:32px;margin-bottom:8px">📎</div>
          <div style="font-weight:600;font-size:var(--text-sm);margin-bottom:4px">Klik atau seret file ke sini</div>
          <div style="font-size:var(--text-xs);color:var(--color-text-secondary)">JPG, PNG, MP4, MOV · Maks. 5 file · 10MB per file</div>
        </div>

        <input type="file" name="lampiran[]" id="lampiran-input"
          accept=".jpg,.jpeg,.png,.mp4,.mov" multiple style="display:none"
          onchange="previewFiles(this.files)">

        {{-- Preview container --}}
        <div id="preview-container" style="display:flex;flex-wrap:wrap;gap:10px;margin-top:12px"></div>

        @error('lampiran')<div class="form-error">{{ $message }}</div>@enderror
        @error('lampiran.*')<div class="form-error">{{ $message }}</div>@enderror
      </div>
    </div>

    {{-- Privasi --}}
    <div class="card" style="margin-bottom:24px">
      <div class="card__body">
        <label style="display:flex;align-items:flex-start;gap:12px;cursor:pointer">
          <input type="checkbox" name="is_anonim" value="1" @checked(old('is_anonim'))
            style="width:16px;height:16px;accent-color:var(--color-brand);margin-top:2px;flex-shrink:0">
          <div>
            <div style="font-weight:600;font-size:var(--text-sm)">🔒 Kirim secara anonim</div>
            <div style="font-size:var(--text-xs);color:var(--color-text-secondary);margin-top:2px;line-height:1.5">
              Nama Anda tidak akan ditampilkan di halaman pengaduan, namun pengurus RW tetap dapat melihat identitas Anda untuk keperluan tindak lanjut.
            </div>
          </div>
        </label>
      </div>
    </div>

    <div style="display:flex;gap:10px;justify-content:flex-end">
      <a href="{{ route('pengaduan.index') }}" class="btn btn--ghost">Batal</a>
      <button type="submit" class="btn btn--primary" id="btn-submit">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
        Kirim Pengaduan
      </button>
    </div>

  </form>
@endsection

@push('scripts')
<script>
// Tipe label highlight
document.querySelectorAll('.tipe-label').forEach(label => {
  const radio = label.querySelector('input[type=radio]');
  function update() {
    document.querySelectorAll('.tipe-label').forEach(l => {
      l.style.borderColor = 'var(--color-border-strong)';
      l.style.background  = '';
    });
    if (radio.checked) {
      label.style.borderColor = 'var(--color-brand)';
      label.style.background  = 'var(--prim-blue-50)';
    }
  }
  radio.addEventListener('change', update);
  if (radio.checked) update();
});

// Character counters
[
  ['judul-input',    'judul-count',    200],
  ['deskripsi-input','deskripsi-count',5000],
].forEach(([inputId, countId, max]) => {
  const el  = document.getElementById(inputId);
  const cnt = document.getElementById(countId);
  if (!el || !cnt) return;
  el.addEventListener('input', () => {
    const n = el.value.length;
    cnt.textContent = `${n} / ${max}`;
    cnt.style.color = n > max * 0.9 ? 'var(--color-danger)' : 'var(--color-text-tertiary)';
  });
});

// File preview
function previewFiles(files) {
  const container = document.getElementById('preview-container');
  container.innerHTML = '';
  Array.from(files).slice(0, 5).forEach((file, i) => {
    const wrap = document.createElement('div');
    wrap.style.cssText = 'position:relative;width:100px;height:80px;border-radius:var(--radius-md);overflow:hidden;border:1px solid var(--color-border)';

    if (file.type.startsWith('image/')) {
      const img = document.createElement('img');
      img.style.cssText = 'width:100%;height:100%;object-fit:cover';
      img.src = URL.createObjectURL(file);
      wrap.appendChild(img);
    } else {
      wrap.style.cssText += ';display:flex;align-items:center;justify-content:center;background:var(--color-bg);font-size:11px;text-align:center;padding:8px';
      wrap.innerHTML = `<div>🎥<br><span style="font-size:10px">${file.name.slice(0,20)}</span></div>`;
    }

    // Remove button
    const rm = document.createElement('button');
    rm.type = 'button';
    rm.innerHTML = '✕';
    rm.style.cssText = 'position:absolute;top:4px;right:4px;background:rgba(0,0,0,0.6);color:#fff;border:none;border-radius:50%;width:18px;height:18px;cursor:pointer;font-size:10px;display:flex;align-items:center;justify-content:center';
    rm.addEventListener('click', () => wrap.remove());
    wrap.appendChild(rm);

    container.appendChild(wrap);
  });
}

function handleDrop(e) {
  e.preventDefault();
  document.getElementById('drop-zone').style.borderColor = 'var(--color-border-strong)';
  document.getElementById('drop-zone').style.background  = '';
  const files = e.dataTransfer.files;
  // Assign ke input agar ikut di-submit
  const dt   = new DataTransfer();
  Array.from(files).forEach(f => dt.items.add(f));
  document.getElementById('lampiran-input').files = dt.files;
  previewFiles(files);
}
</script>
@endpush
