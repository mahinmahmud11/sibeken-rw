<div class="card" style="margin-bottom:16px">
  <div class="card__header"><div class="card__title">Informasi Program</div></div>
  <div class="card__body">
    <div class="form-group">
      <label class="form-label form-label--required">Nama Program</label>
      <input type="text" name="nama" class="form-control @error('nama') form-control--error @enderror"
        value="{{ old('nama', $banso->nama ?? '') }}"
        placeholder="Contoh: Bantuan Sembako Ramadhan, BLT Dana Desa..." required>
      @error('nama')<div class="form-error">{{ $message }}</div>@enderror
    </div>

    <div class="grid grid-cols-2" style="gap:16px">
      <div class="form-group">
        <label class="form-label form-label--required">Tipe Bantuan</label>
        <select name="tipe" class="form-control @error('tipe') form-control--error @enderror" required>
          <option value="">— Pilih Tipe —</option>
          @foreach(\App\Models\BansosProgram::TIPE as $k => $cfg)
            <option value="{{ $k }}" @selected(old('tipe', $banso->tipe ?? '') == $k)>
              {{ $cfg['icon'] }} {{ $cfg['label'] }}
            </option>
          @endforeach
        </select>
        @error('tipe')<div class="form-error">{{ $message }}</div>@enderror
      </div>
      <div class="form-group">
        <label class="form-label">Sumber Dana</label>
        <input type="text" name="sumber_dana" class="form-control @error('sumber_dana') form-control--error @enderror"
          value="{{ old('sumber_dana', $banso->sumber_dana ?? '') }}"
          placeholder="Contoh: APBD, Dana Desa, Donatur...">
        @error('sumber_dana')<div class="form-error">{{ $message }}</div>@enderror
      </div>
    </div>

    <div class="form-group">
      <label class="form-label">Deskripsi Program</label>
      <textarea name="deskripsi" class="form-control @error('deskripsi') form-control--error @enderror"
        rows="3" placeholder="Jelaskan detail program, kriteria penerima, dll...">{{ old('deskripsi', $banso->deskripsi ?? '') }}</textarea>
      @error('deskripsi')<div class="form-error">{{ $message }}</div>@enderror
    </div>
  </div>
</div>

<div class="card" style="margin-bottom:16px">
  <div class="card__header"><div class="card__title">Waktu & Target</div></div>
  <div class="card__body">
    <div class="grid grid-cols-2" style="gap:16px">
      <div class="form-group">
        <label class="form-label form-label--required">Tanggal Mulai</label>
        <input type="date" name="tanggal_mulai" class="form-control @error('tanggal_mulai') form-control--error @enderror"
          value="{{ old('tanggal_mulai', isset($banso) ? $banso->tanggal_mulai->format('Y-m-d') : '') }}" required>
        @error('tanggal_mulai')<div class="form-error">{{ $message }}</div>@enderror
      </div>
      <div class="form-group">
        <label class="form-label form-label--required">Tanggal Selesai</label>
        <input type="date" name="tanggal_selesai" class="form-control @error('tanggal_selesai') form-control--error @enderror"
          value="{{ old('tanggal_selesai', isset($banso) ? $banso->tanggal_selesai->format('Y-m-d') : '') }}" required>
        @error('tanggal_selesai')<div class="form-error">{{ $message }}</div>@enderror
      </div>
    </div>

    <div class="grid grid-cols-2" style="gap:16px">
      <div class="form-group">
        <label class="form-label">Target Jumlah Penerima</label>
        <input type="number" name="target_penerima" class="form-control @error('target_penerima') form-control--error @enderror"
          value="{{ old('target_penerima', $banso->target_penerima ?? '') }}"
          placeholder="Contoh: 100">
        <div class="form-hint">Opsional, untuk estimasi kuota.</div>
        @error('target_penerima')<div class="form-error">{{ $message }}</div>@enderror
      </div>
      <div class="form-group">
        <label class="form-label">Nilai per Penerima (Rp)</label>
        <input type="number" name="nilai_per_penerima" class="form-control @error('nilai_per_penerima') form-control--error @enderror"
          value="{{ old('nilai_per_penerima', $banso->nilai_per_penerima ?? '') }}"
          placeholder="Contoh: 300000">
        <div class="form-hint">Kosongkan jika bukan berupa uang tetap.</div>
        @error('nilai_per_penerima')<div class="form-error">{{ $message }}</div>@enderror
      </div>
    </div>
  </div>
</div>
