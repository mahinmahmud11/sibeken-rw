@extends('layouts.app')
@section('page-title', 'Ajukan Surat')

@section('content')
<div class="page" style="max-width:800px">

  <div class="page__header">
    <div class="page__meta">
      <h1 class="page__title">Ajukan Surat Baru</h1>
      <p class="page__desc">Pilih jenis surat dan isi formulir pengajuan.</p>
    </div>
    <a href="{{ route('surat.index') }}" class="btn btn--ghost">← Kembali</a>
  </div>

  <form method="POST" action="{{ route('surat.store') }}" id="form-surat">
    @csrf

    {{-- Warga selector (pengurus saja) --}}
    @can('manage-warga')
      @if(!$warga)
      <div class="card" style="margin-bottom:16px">
        <div class="card__header"><div class="card__title">Pilih Pemohon</div></div>
        <div class="card__body">
          <div class="form-group">
            <label class="form-label form-label--required">Warga Pemohon</label>
            <input type="text" id="warga-search" placeholder="Ketik nama atau NIK..."
              class="form-control" autocomplete="off">
            <input type="hidden" name="warga_id" id="warga-id" value="{{ old('warga_id') }}">
            <div id="warga-results" style="display:none;position:absolute;background:var(--color-surface);border:1px solid var(--color-border);border-radius:var(--radius-md);z-index:50;width:100%;max-height:200px;overflow-y:auto;box-shadow:var(--shadow-md);margin-top:2px"></div>
            <div class="form-hint">Warga yang sudah terdaftar di database RW.</div>
            @error('warga_id')<div class="form-error">{{ $message }}</div>@enderror
          </div>
          <div id="warga-preview" style="display:none;padding:12px;background:var(--color-info-bg);border:1px solid var(--color-info-border);border-radius:var(--radius-md);font-size:var(--text-sm)"></div>
        </div>
      </div>
      @else
      <input type="hidden" name="warga_id" value="{{ $warga->id }}">
      <div class="alert alert--info" style="margin-bottom:16px">
        <span>Mengajukan surat untuk: <strong>{{ $warga->nama_lengkap }}</strong> — NIK {{ $warga->nik }}</span>
      </div>
      @endif
    @else
      <input type="hidden" name="warga_id" value="{{ auth()->user()->warga?->id }}">
    @endcan

    {{-- Pilih jenis surat --}}
    <div class="card" style="margin-bottom:16px">
      <div class="card__header"><div class="card__title">Jenis Surat</div></div>
      <div class="card__body">
        <div class="grid grid-cols-2" style="gap:10px" id="jenis-grid">
          @foreach(\App\Models\Surat::JENIS_LIST as $key => $cfg)
          <label style="
            display:flex;align-items:flex-start;gap:12px;
            padding:14px;cursor:pointer;
            border:1.5px solid var(--color-border-strong);
            border-radius:var(--radius-lg);
            transition:all 150ms;
          " class="jenis-label" data-jenis="{{ $key }}">
            <input type="radio" name="jenis_surat" value="{{ $key }}"
              @checked(old('jenis_surat') === $key)
              style="margin-top:2px;accent-color:var(--color-brand)">
            <div>
              <div style="font-weight:600;font-size:var(--text-sm)">{{ $cfg['icon'] }} {{ $cfg['label'] }}</div>
              <div style="font-size:var(--text-xs);color:var(--color-text-secondary);margin-top:2px">{{ $cfg['desc'] }}</div>
            </div>
          </label>
          @endforeach
        </div>
        @error('jenis_surat')<div class="form-error" style="margin-top:8px">{{ $message }}</div>@enderror
      </div>
    </div>

    {{-- Form utama --}}
    <div class="card" style="margin-bottom:16px">
      <div class="card__header"><div class="card__title">Detail Pengajuan</div></div>
      <div class="card__body">
        <div class="form-group">
          <label class="form-label form-label--required" for="perihal">Perihal</label>
          <input type="text" id="perihal" name="perihal" class="form-control {{ $errors->has('perihal') ? 'form-control--error' : '' }}"
            value="{{ old('perihal') }}" placeholder="Contoh: Permohonan Surat Keterangan Domisili">
          @error('perihal')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
          <label class="form-label form-label--required" for="keperluan">Keperluan / Tujuan Penggunaan</label>
          <textarea id="keperluan" name="keperluan" class="form-control {{ $errors->has('keperluan') ? 'form-control--error' : '' }}"
            rows="3" placeholder="Jelaskan secara singkat untuk apa surat ini akan digunakan...">{{ old('keperluan') }}</textarea>
          @error('keperluan')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        {{-- Dynamic fields per jenis surat --}}
        <div id="dynamic-fields"></div>

        <div class="form-group">
          <label class="form-label" for="catatan_pemohon">Catatan Tambahan (opsional)</label>
          <textarea id="catatan_pemohon" name="catatan_pemohon" class="form-control"
            rows="2" placeholder="Informasi tambahan yang perlu disampaikan ke pengurus...">{{ old('catatan_pemohon') }}</textarea>
        </div>
      </div>
    </div>

    <div style="display:flex;gap:10px;justify-content:flex-end">
      <a href="{{ route('surat.index') }}" class="btn btn--ghost">Batal</a>
      <button type="submit" class="btn btn--primary">Ajukan Surat →</button>
    </div>
  </form>
</div>

@push('scripts')
<script>
// ── Highlight jenis surat yang dipilih ─────────────────────
document.querySelectorAll('.jenis-label').forEach(label => {
  const radio = label.querySelector('input[type=radio]');

  function update() {
    document.querySelectorAll('.jenis-label').forEach(l => {
      l.style.borderColor = 'var(--color-border-strong)';
      l.style.background  = '';
    });
    if (radio.checked) {
      label.style.borderColor = 'var(--color-brand)';
      label.style.background  = 'var(--prim-blue-50)';
      renderDynamicFields(radio.value);
    }
  }

  radio.addEventListener('change', update);
  if (radio.checked) update();
});

// ── Dynamic extra fields per jenis ─────────────────────────
const extraFields = {
  kematian: [
    { name:'data_tambahan[nama_almarhum]',    label:'Nama Almarhum/ah',   type:'text',     required:true },
    { name:'data_tambahan[tanggal_meninggal]',label:'Tanggal Meninggal',  type:'date',     required:true },
    { name:'data_tambahan[tempat_meninggal]', label:'Tempat Meninggal',   type:'text',     required:true },
    { name:'data_tambahan[penyebab]',         label:'Penyebab Kematian',  type:'text',     required:false },
  ],
  kelahiran: [
    { name:'data_tambahan[nama_bayi]',     label:'Nama Bayi',         type:'text',     required:true },
    { name:'data_tambahan[tanggal_lahir]', label:'Tanggal Lahir Bayi',type:'date',     required:true },
    { name:'data_tambahan[jenis_kelamin]', label:'Jenis Kelamin',     type:'select',   required:true, options:[{v:'L',l:'Laki-laki'},{v:'P',l:'Perempuan'}] },
    { name:'data_tambahan[nama_ayah]',     label:'Nama Ayah',         type:'text',     required:true },
    { name:'data_tambahan[nama_ibu]',      label:'Nama Ibu',          type:'text',     required:true },
  ],
  pindah: [
    { name:'data_tambahan[alamat_tujuan]', label:'Alamat Tujuan',  type:'text',  required:true },
    { name:'data_tambahan[kota_tujuan]',   label:'Kota/Kab Tujuan',type:'text',  required:true },
    { name:'data_tambahan[alasan_pindah]', label:'Alasan Pindah',  type:'text',  required:false },
  ],
  usaha: [
    { name:'data_tambahan[nama_usaha]',  label:'Nama Usaha',   type:'text', required:true },
    { name:'data_tambahan[jenis_usaha]', label:'Jenis Usaha',  type:'text', required:true },
    { name:'data_tambahan[alamat_usaha]',label:'Alamat Usaha', type:'text', required:true },
  ],
};

function renderDynamicFields(jenis) {
  const container = document.getElementById('dynamic-fields');
  const fields    = extraFields[jenis] || [];

  if (!fields.length) { container.innerHTML = ''; return; }

  const title = document.createElement('div');
  title.style.cssText = 'font-size:var(--text-xs);font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:var(--color-text-secondary);margin:16px 0 12px;padding-top:16px;border-top:1px solid var(--color-border)';
  title.textContent = 'Data Tambahan';
  container.innerHTML = '';
  container.appendChild(title);

  const grid = document.createElement('div');
  grid.style.cssText = 'display:grid;grid-template-columns:1fr 1fr;gap:14px';

  fields.forEach(f => {
    const grp = document.createElement('div');
    grp.className = 'form-group';
    grp.style.margin = '0';

    const lbl = document.createElement('label');
    lbl.className = 'form-label' + (f.required ? ' form-label--required' : '');
    lbl.textContent = f.label;
    grp.appendChild(lbl);

    let el;
    if (f.type === 'select') {
      el = document.createElement('select');
      el.className = 'form-control';
      el.name = f.name;
      f.options.forEach(o => {
        const opt = document.createElement('option');
        opt.value = o.v; opt.textContent = o.l;
        el.appendChild(opt);
      });
    } else {
      el = document.createElement('input');
      el.type = f.type;
      el.className = 'form-control';
      el.name = f.name;
    }
    if (f.required) el.required = true;
    grp.appendChild(el);
    grid.appendChild(grp);
  });

  container.appendChild(grid);
}

// ── Warga autocomplete ─────────────────────────────────────
const wargaSearch = document.getElementById('warga-search');
if (wargaSearch) {
  let timer;
  wargaSearch.addEventListener('input', function() {
    clearTimeout(timer);
    const q = this.value.trim();
    if (q.length < 2) { document.getElementById('warga-results').style.display = 'none'; return; }
    timer = setTimeout(() => {
      fetch(`/api/warga/autocomplete?q=${encodeURIComponent(q)}`)
        .then(r => r.json())
        .then(data => {
          const box = document.getElementById('warga-results');
          box.innerHTML = '';
          if (!data.length) {
            box.innerHTML = '<div style="padding:12px;font-size:13px;color:var(--color-text-secondary)">Warga tidak ditemukan</div>';
          } else {
            data.forEach(w => {
              const item = document.createElement('div');
              item.style.cssText = 'padding:10px;cursor:pointer;border-bottom:1px solid var(--color-border);font-size:13px';
              item.innerHTML = `<strong>${w.text}</strong><div style="font-size:11px;color:var(--color-text-secondary)">RT ${w.rt} · NIK ${w.nik}</div>`;
              item.addEventListener('click', () => {
                document.getElementById('warga-id').value = w.id;
                wargaSearch.value = w.text;
                document.getElementById('warga-preview').innerHTML = `Pemohon terpilih: <strong>${w.text}</strong> · RT ${w.rt} · NIK ${w.nik}`;
                document.getElementById('warga-preview').style.display = 'block';
                box.style.display = 'none';
              });
              box.appendChild(item);
            });
          }
          box.style.display = 'block';
        });
    }, 300);
  });
}
</script>
@endpush
@endsection
