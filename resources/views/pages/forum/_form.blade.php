<div class="form-group">
  <label class="form-label form-label--required">Kategori Topik</label>
  <select name="kategori" class="form-control @error('kategori') form-control--error @enderror">
    <option value="">— Pilih Kategori —</option>
    @foreach(\App\Models\ForumTopik::KATEGORI as $id => $cfg)
      <option value="{{ $id }}" @selected(old('kategori', $topik->kategori ?? '') == $id)>
        {{ $cfg['label'] }}
      </option>
    @endforeach
  </select>
  @error('kategori_id')<div class="form-error">{{ $message }}</div>@enderror
</div>

<div class="form-group">
  <label class="form-label form-label--required">Judul Diskusi</label>
  <input type="text" name="judul" class="form-control @error('judul') form-control--error @enderror"
    value="{{ old('judul', $topik->judul ?? '') }}"
    placeholder="Ketik judul diskusi yang menarik..." maxlength="150">
  @error('judul')<div class="form-error">{{ $message }}</div>@enderror
</div>

<div class="form-group">
  <label class="form-label form-label--required">Isi Pesan / Deskripsi</label>
  <textarea name="konten" class="form-control @error('konten') form-control--error @enderror"
    rows="8" placeholder="Tuliskan isi diskusi atau pengumuman Anda secara lengkap...">{{ old('konten', $topik->konten ?? '') }}</textarea>
  @error('konten')<div class="form-error">{{ $message }}</div>@enderror
</div>

@can('pengurus-rw')
  <div style="display:flex;gap:20px;margin-top:10px">
    <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
      <input type="checkbox" name="is_pinned" value="1" @checked(old('is_pinned', $topik->is_pinned ?? false))>
      <span style="font-size:var(--text-sm)">📌 Pin ke Atas</span>
    </label>
    <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
      <input type="checkbox" name="is_locked" value="1" @checked(old('is_locked', $topik->is_locked ?? false))>
      <span style="font-size:var(--text-sm)">🔒 Kunci Diskusi</span>
    </label>
  </div>
@endcan
