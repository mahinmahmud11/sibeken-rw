@php
  $isEdit  = isset($warga) && $warga !== null;
  $action  = $isEdit ? route('warga.update', $warga) : route('warga.store');
  $method  = $isEdit ? 'PUT' : 'POST';
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" id="warga-form">
  @csrf
  @method($method)

  {{-- ── Seksi Identitas ── --}}
  <div class="card" style="margin-bottom:16px">
    <div class="card__header">
      <div class="card__title">Identitas Diri</div>
    </div>
    <div class="card__body">
      <div class="grid grid-cols-2" style="gap:16px">

        <div class="form-group">
          <label class="form-label form-label--required" for="nik">NIK</label>
          <input type="text" id="nik" name="nik" class="form-control {{ $errors->has('nik') ? 'form-control--error' : '' }}"
            value="{{ old('nik', $warga?->nik) }}"
            placeholder="16 digit NIK" maxlength="16" inputmode="numeric" pattern="\d{16}">
          @error('nik')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
          <label class="form-label form-label--required" for="no_kk">Nomor Kartu Keluarga</label>
          <input type="text" id="no_kk" name="no_kk" class="form-control {{ $errors->has('no_kk') ? 'form-control--error' : '' }}"
            value="{{ old('no_kk', $warga?->no_kk) }}"
            placeholder="16 digit No. KK" maxlength="16" inputmode="numeric">
          @error('no_kk')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-group" style="grid-column:span 2">
          <label class="form-label form-label--required" for="nama_lengkap">Nama Lengkap</label>
          <input type="text" id="nama_lengkap" name="nama_lengkap" class="form-control {{ $errors->has('nama_lengkap') ? 'form-control--error' : '' }}"
            value="{{ old('nama_lengkap', $warga?->nama_lengkap) }}"
            placeholder="Sesuai KTP">
          @error('nama_lengkap')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
          <label class="form-label form-label--required" for="jenis_kelamin">Jenis Kelamin</label>
          <select id="jenis_kelamin" name="jenis_kelamin" class="form-control">
            <option value="L" @selected(old('jenis_kelamin', $warga?->jenis_kelamin) === 'L')>Laki-laki</option>
            <option value="P" @selected(old('jenis_kelamin', $warga?->jenis_kelamin) === 'P')>Perempuan</option>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label form-label--required" for="agama">Agama</label>
          <select id="agama" name="agama" class="form-control">
            @foreach(['Islam','Kristen','Katolik','Hindu','Buddha','Konghucu','Lainnya'] as $ag)
              <option value="{{ $ag }}" @selected(old('agama', $warga?->agama) === $ag)>{{ $ag }}</option>
            @endforeach
          </select>
        </div>

        <div class="form-group">
          <label class="form-label form-label--required" for="tempat_lahir">Tempat Lahir</label>
          <input type="text" id="tempat_lahir" name="tempat_lahir" class="form-control"
            value="{{ old('tempat_lahir', $warga?->tempat_lahir) }}" placeholder="Kota lahir">
        </div>

        <div class="form-group">
          <label class="form-label form-label--required" for="tanggal_lahir">Tanggal Lahir</label>
          <input type="date" id="tanggal_lahir" name="tanggal_lahir" class="form-control"
            value="{{ old('tanggal_lahir', $warga?->tanggal_lahir?->format('Y-m-d')) }}"
            max="{{ date('Y-m-d') }}">
        </div>

        <div class="form-group">
          <label class="form-label form-label--required" for="status_perkawinan">Status Perkawinan</label>
          <select id="status_perkawinan" name="status_perkawinan" class="form-control">
            @foreach(['Belum Kawin','Kawin','Cerai Hidup','Cerai Mati'] as $sp)
              <option value="{{ $sp }}" @selected(old('status_perkawinan', $warga?->status_perkawinan) === $sp)>{{ $sp }}</option>
            @endforeach
          </select>
        </div>

        <div class="form-group">
          <label class="form-label" for="golongan_darah">Golongan Darah</label>
          <select id="golongan_darah" name="golongan_darah" class="form-control">
            <option value="">Tidak diketahui</option>
            @foreach(['A','B','AB','O','A+','A-','B+','B-','AB+','AB-','O+','O-'] as $gb)
              <option value="{{ $gb }}" @selected(old('golongan_darah', $warga?->golongan_darah) === $gb)>{{ $gb }}</option>
            @endforeach
          </select>
        </div>

        <div class="form-group">
          <label class="form-label" for="pekerjaan">Pekerjaan</label>
          <input type="text" id="pekerjaan" name="pekerjaan" class="form-control"
            value="{{ old('pekerjaan', $warga?->pekerjaan) }}" placeholder="Pekerjaan saat ini">
        </div>

        <div class="form-group">
          <label class="form-label" for="pendidikan">Pendidikan Terakhir</label>
          <select id="pendidikan" name="pendidikan" class="form-control">
            <option value="">— Pilih —</option>
            @foreach(['Tidak Sekolah','SD/Sederajat','SMP/Sederajat','SMA/Sederajat','D1/D2','D3','S1','S2','S3'] as $pd)
              <option value="{{ $pd }}" @selected(old('pendidikan', $warga?->pendidikan) === $pd)>{{ $pd }}</option>
            @endforeach
          </select>
        </div>

      </div>
    </div>
  </div>

  {{-- ── Seksi Domisili ── --}}
  <div class="card" style="margin-bottom:16px">
    <div class="card__header"><div class="card__title">Domisili & Keluarga</div></div>
    <div class="card__body">
      <div class="grid grid-cols-2" style="gap:16px">

        <div class="form-group">
          <label class="form-label form-label--required" for="rt_id">RT</label>
          <select id="rt_id" name="rt_id" class="form-control">
            @foreach($rts as $rt)
              <option value="{{ $rt->id }}" @selected(old('rt_id', $warga?->rt_id) == $rt->id)>RT {{ $rt->nomor }}</option>
            @endforeach
          </select>
        </div>

        <div class="form-group">
          <label class="form-label" for="status_domisili">Status Domisili</label>
          <select id="status_domisili" name="status_domisili" class="form-control">
            @foreach(['tetap'=>'Tetap','kontrak'=>'Kontrak','kos'=>'Kos','numpang'=>'Numpang'] as $val => $lbl)
              <option value="{{ $val }}" @selected(old('status_domisili', $warga?->status_domisili) === $val)>{{ $lbl }}</option>
            @endforeach
          </select>
        </div>

        <div class="form-group" style="grid-column:span 2">
          <label class="form-label" for="alamat">Alamat Lengkap</label>
          <textarea id="alamat" name="alamat" class="form-control" rows="3" placeholder="Jalan, No. rumah, Blok...">{{ old('alamat', $warga?->alamat) }}</textarea>
        </div>

        <div class="form-group">
          <label class="form-label" for="status_dalam_keluarga">Status dalam Keluarga</label>
          <input type="text" id="status_dalam_keluarga" name="status_dalam_keluarga" class="form-control"
            value="{{ old('status_dalam_keluarga', $warga?->status_dalam_keluarga) }}"
            placeholder="Kepala / Istri / Anak / Menantu / ...">
        </div>

        <div class="form-group" style="display:flex;align-items:center;gap:12px;margin-top:32px">
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:var(--text-sm)">
            <input type="checkbox" name="is_kepala_keluarga" value="1"
              @checked(old('is_kepala_keluarga', $warga?->is_kepala_keluarga))
              style="width:16px;height:16px;accent-color:var(--color-brand)">
            <span>Kepala Keluarga</span>
          </label>
        </div>

      </div>
    </div>
  </div>

  {{-- ── Seksi Program Sosial ── --}}
  <div class="card" style="margin-bottom:16px">
    <div class="card__header"><div class="card__title">Program Sosial & Kesehatan</div></div>
    <div class="card__body">
      <div class="grid grid-cols-2" style="gap:16px">

        <div class="form-group">
          <label class="form-label">BPJS Kesehatan</label>
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:var(--text-sm)">
            <input type="checkbox" name="bpjs_kesehatan" value="1"
              @checked(old('bpjs_kesehatan', $warga?->bpjs_kesehatan))
              id="bpjs-cb"
              style="width:16px;height:16px;accent-color:var(--color-brand)">
            Memiliki BPJS Kesehatan
          </label>
        </div>

        <div class="form-group" id="no-bpjs-field" style="{{ old('bpjs_kesehatan', $warga?->bpjs_kesehatan) ? '' : 'display:none' }}">
          <label class="form-label" for="no_bpjs_kesehatan">Nomor BPJS Kesehatan</label>
          <input type="text" id="no_bpjs_kesehatan" name="no_bpjs_kesehatan" class="form-control"
            value="{{ old('no_bpjs_kesehatan', $warga?->no_bpjs_kesehatan) }}" placeholder="13 digit">
        </div>

        <div class="form-group">
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:var(--text-sm)">
            <input type="checkbox" name="bpjs_ketenagakerjaan" value="1"
              @checked(old('bpjs_ketenagakerjaan', $warga?->bpjs_ketenagakerjaan))
              style="width:16px;height:16px;accent-color:var(--color-brand)">
            Memiliki BPJS Ketenagakerjaan
          </label>
        </div>

        <div class="form-group">
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:var(--text-sm)">
            <input type="checkbox" name="is_dtks" value="1"
              @checked(old('is_dtks', $warga?->is_dtks))
              style="width:16px;height:16px;accent-color:var(--color-brand)">
            Terdaftar dalam DTKS (Data Terpadu Kesejahteraan Sosial)
          </label>
        </div>

      </div>
    </div>
  </div>

  {{-- ── Seksi Dokumen ── --}}
  <div class="card" style="margin-bottom:24px">
    <div class="card__header"><div class="card__title">Dokumen Pendukung</div></div>
    <div class="card__body">
      <div class="grid grid-cols-3" style="gap:16px">
        @foreach([['ktp','Foto KTP'],['kk','Foto Kartu Keluarga'],['foto','Pas Foto']] as [$field, $label])
        <div class="form-group">
          <label class="form-label" for="{{ $field }}">{{ $label }}</label>
          @if($warga && $warga->{"{$field}_path"})
            <div style="margin-bottom:8px;font-size:var(--text-xs);color:var(--color-success)">✓ Sudah diupload</div>
          @endif
          <input type="file" id="{{ $field }}" name="{{ $field }}"
            class="form-control"
            accept="{{ $field === 'foto' ? '.jpg,.jpeg,.png' : '.jpg,.jpeg,.png,.pdf' }}">
          <div class="form-hint">{{ $field === 'foto' ? 'JPG/PNG, maks. 1MB' : 'JPG/PNG/PDF, maks. 2MB' }}</div>
        </div>
        @endforeach
      </div>
    </div>
  </div>

  {{-- Actions --}}
  <div style="display:flex;gap:10px;justify-content:flex-end">
    <a href="{{ route('warga.index') }}" class="btn btn--ghost">Batal</a>
    <button type="submit" class="btn btn--primary">
      {{ $isEdit ? 'Perbarui Data' : 'Simpan Data Warga' }}
    </button>
  </div>

</form>

@push('scripts')
<script>
  // Toggle no BPJS field
  document.getElementById('bpjs-cb').addEventListener('change', function() {
    document.getElementById('no-bpjs-field').style.display = this.checked ? '' : 'none';
  });

  // NIK formatter
  document.getElementById('nik').addEventListener('input', function() {
    this.value = this.value.replace(/\D/g, '').slice(0, 16);
  });
  document.getElementById('no_kk').addEventListener('input', function() {
    this.value = this.value.replace(/\D/g, '').slice(0, 16);
  });
</script>
@endpush
