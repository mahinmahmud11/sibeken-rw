<div class="card" style="margin-bottom:16px">
  <div class="card__header"><div class="card__title">Informasi Dasar</div></div>
  <div class="card__body">
    <div class="form-group">
      <label class="form-label form-label--required">Judul Kegiatan</label>
      <input type="text" name="judul" class="form-control @error('judul') form-control--error @enderror"
        value="{{ old('judul', $agenda->judul ?? '') }}"
        placeholder="Contoh: Kerja Bakti Massal, Rapat Rutin RW..." required>
      @error('judul')<div class="form-error">{{ $message }}</div>@enderror
    </div>

    <div class="grid grid-cols-2" style="gap:16px">
      <div class="form-group">
        <label class="form-label form-label--required">Kategori</label>
        <select name="kategori" class="form-control @error('kategori') form-control--error @enderror" required>
          <option value="">— Pilih Kategori —</option>
          @foreach(\App\Models\Agenda::KATEGORI as $k => $cfg)
            <option value="{{ $k }}" @selected(old('kategori', $agenda->kategori ?? '') == $k)>
              {{ $cfg['icon'] }} {{ $cfg['label'] }}
            </option>
          @endforeach
        </select>
        @error('kategori')<div class="form-error">{{ $message }}</div>@enderror
      </div>
      <div class="form-group">
        <label class="form-label">Lokasi</label>
        <input type="text" name="lokasi" class="form-control @error('lokasi') form-control--error @enderror"
          value="{{ old('lokasi', $agenda->lokasi ?? '') }}"
          placeholder="Contoh: Balai Warga, Lapangan RT 01...">
        @error('lokasi')<div class="form-error">{{ $message }}</div>@enderror
      </div>
    </div>
  </div>
</div>

<div class="card" style="margin-bottom:16px">
  <div class="card__header"><div class="card__title">Waktu Pelaksanaan</div></div>
  <div class="card__body">
    <div class="grid grid-cols-2" style="gap:16px">
      <div class="form-group">
        <label class="form-label form-label--required">Mulai</label>
        <input type="datetime-local" name="tanggal_mulai" class="form-control @error('tanggal_mulai') form-control--error @enderror"
          value="{{ old('tanggal_mulai', isset($agenda) ? $agenda->tanggal_mulai->format('Y-m-d\TH:i') : '') }}" required>
        @error('tanggal_mulai')<div class="form-error">{{ $message }}</div>@enderror
      </div>
      <div class="form-group">
        <label class="form-label form-label--required">Selesai</label>
        <input type="datetime-local" name="tanggal_selesai" class="form-control @error('tanggal_selesai') form-control--error @enderror"
          value="{{ old('tanggal_selesai', isset($agenda) ? $agenda->tanggal_selesai->format('Y-m-d\TH:i') : '') }}" required>
        @error('tanggal_selesai')<div class="form-error">{{ $message }}</div>@enderror
      </div>
    </div>
  </div>
</div>

<div class="card" style="margin-bottom:16px">
  <div class="card__header"><div class="card__title">Detail & Pengaturan</div></div>
  <div class="card__body">
    <div class="form-group">
      <label class="form-label">Deskripsi / Agenda Kegiatan</label>
      <textarea name="deskripsi" class="form-control @error('deskripsi') form-control--error @enderror"
        rows="5" placeholder="Jelaskan detail kegiatan, perlengkapan yang perlu dibawa, dll...">{{ old('deskripsi', $agenda->deskripsi ?? '') }}</textarea>
      @error('deskripsi')<div class="form-error">{{ $message }}</div>@enderror
    </div>

    <div class="grid grid-cols-2" style="gap:16px">
      <div class="form-group">
        <label class="form-label">Target Peserta (RT)</label>
        <select name="target_rt_id" class="form-control @error('target_rt_id') form-control--error @enderror">
          <option value="">Semua RT di RW {{ auth()->user()->rw?->nomor }}</option>
          @foreach($rts ?? [] as $rt)
            <option value="{{ $rt->id }}" @selected(old('target_rt_id', $agenda->target_rt_id ?? '') == $rt->id)>
              RT {{ $rt->nomor }}
            </option>
          @endforeach
        </select>
        <div class="form-hint">Kosongkan jika untuk seluruh warga RW.</div>
        @error('target_rt_id')<div class="form-error">{{ $message }}</div>@enderror
      </div>
      <div class="form-group">
        <label class="form-label">Opsi Tambahan</label>
        <div style="padding:8px 0">
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
            <input type="checkbox" name="is_wajib_hadir" value="1" @checked(old('is_wajib_hadir', $agenda->is_wajib_hadir ?? false))>
            <span style="font-size:var(--text-sm);font-weight:600">⚠ Wajib Hadir bagi Pengurus/Warga</span>
          </label>
        </div>
      </div>
    </div>
  </div>
</div>
