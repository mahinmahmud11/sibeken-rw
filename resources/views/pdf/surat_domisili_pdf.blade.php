{{--
  PDF TEMPLATE — Surat Keterangan Domisili
  resources/views/pdf/surat/domisili.blade.php

  Dirender via DomPDF. Semua style harus inline / internal <style>.
  Tidak ada external CDN.
--}}
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }

  body {
    font-family: 'DejaVu Sans', serif;
    font-size: 12pt;
    color: #000;
    background: #fff;
  }

  .page {
    padding: 1.2cm 2cm 1.5cm 2.5cm;  /* margin surat resmi */
    min-height: 27cm;
    position: relative;
  }

  /* ── KOP SURAT ── */
  .kop {
    display: table;
    width: 100%;
    border-bottom: 3px solid #000;
    padding-bottom: 8pt;
    margin-bottom: 6pt;
  }

  .kop-logo {
    display: table-cell;
    width: 70pt;
    vertical-align: middle;
    text-align: center;
  }

  .kop-logo img {
    width: 60pt;
    height: 60pt;
    object-fit: contain;
  }

  .kop-logo-placeholder {
    width: 60pt;
    height: 60pt;
    border: 1pt solid #888;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 8pt;
    color: #888;
    text-align: center;
    line-height: 1.3;
  }

  .kop-text {
    display: table-cell;
    vertical-align: middle;
    text-align: center;
    padding: 0 10pt;
  }

  .kop-instansi {
    font-size: 10pt;
    font-weight: normal;
    letter-spacing: 0.5pt;
  }

  .kop-title {
    font-size: 16pt;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 1pt;
    margin: 2pt 0;
  }

  .kop-subtitle {
    font-size: 9pt;
  }

  .kop-alamat {
    font-size: 8.5pt;
    color: #333;
    margin-top: 2pt;
  }

  /* ── JUDUL SURAT ── */
  .surat-judul {
    text-align: center;
    margin: 16pt 0 4pt;
  }

  .surat-judul h2 {
    font-size: 13pt;
    font-weight: bold;
    text-transform: uppercase;
    text-decoration: underline;
    letter-spacing: 0.5pt;
  }

  .nomor-surat {
    text-align: center;
    font-size: 11pt;
    margin-bottom: 14pt;
  }

  /* ── BODY SURAT ── */
  .pembuka {
    margin-bottom: 10pt;
    text-align: justify;
    line-height: 1.8;
    font-size: 11.5pt;
  }

  .data-warga {
    margin: 8pt 0 8pt 20pt;
    width: calc(100% - 20pt);
  }

  .data-row {
    display: table;
    width: 100%;
    margin-bottom: 3pt;
  }

  .data-label {
    display: table-cell;
    width: 120pt;
    font-size: 11pt;
    vertical-align: top;
  }

  .data-colon {
    display: table-cell;
    width: 12pt;
    font-size: 11pt;
  }

  .data-value {
    display: table-cell;
    font-size: 11pt;
    font-weight: bold;
  }

  .penutup {
    margin-top: 10pt;
    text-align: justify;
    line-height: 1.8;
    font-size: 11.5pt;
  }

  /* ── TTD ── */
  .ttd-section {
    margin-top: 20pt;
    display: table;
    width: 100%;
  }

  .ttd-rt {
    display: table-cell;
    width: 45%;
    text-align: center;
    font-size: 10.5pt;
  }

  .ttd-rw {
    display: table-cell;
    width: 45%;
    text-align: center;
    font-size: 10.5pt;
    float: right;
  }

  .ttd-label { margin-bottom: 2pt; }

  .ttd-nama {
    font-weight: bold;
    text-decoration: underline;
    margin-top: 2pt;
  }

  .ttd-img {
    width: 80pt;
    height: 50pt;
    margin: 4pt auto;
    display: block;
    object-fit: contain;
  }

  .ttd-placeholder {
    width: 80pt;
    height: 50pt;
    margin: 4pt auto;
    border-bottom: 1pt solid #000;
  }

  /* ── STEMPEL AREA ── */
  .stempel-area {
    position: absolute;
    width: 70pt;
    height: 70pt;
    border: 1pt dashed #bbb;
    border-radius: 35pt;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 7pt;
    color: #aaa;
    text-align: center;
    line-height: 1.3;
  }

  /* ── FOOTER QR & INFO ── */
  .doc-footer {
    position: absolute;
    bottom: 1cm;
    left: 2.5cm;
    right: 2cm;
    border-top: 0.5pt solid #ccc;
    padding-top: 4pt;
    font-size: 7.5pt;
    color: #888;
    display: table;
    width: calc(100% - 4.5cm);
  }

  .doc-footer-left  { display: table-cell; }
  .doc-footer-right { display: table-cell; text-align: right; }
</style>
</head>
<body>
<div class="page">

  {{-- ── KOP SURAT ── --}}
  <div class="kop">
    <div class="kop-logo">
      @if($logoData)
        <img src="{{ $logoData }}" alt="Logo">
      @else
        <div class="kop-logo-placeholder">LOGO<br>RW</div>
      @endif
    </div>
    <div class="kop-text">
      <div class="kop-instansi">PEMERINTAH KOTA BEKASI</div>
      <div class="kop-instansi">KECAMATAN {{ strtoupper($rw->kecamatan) }}</div>
      <div class="kop-title">RUKUN WARGA {{ str_pad($rw->nomor, 3, '0', STR_PAD_LEFT) }}</div>
      <div class="kop-subtitle">KELURAHAN {{ strtoupper($rw->kelurahan) }}</div>
      <div class="kop-alamat">{{ $rw->alamat_balai ?? 'Kota Bekasi, Jawa Barat' }}</div>
    </div>
  </div>

  {{-- ── JUDUL ── --}}
  <div class="surat-judul">
    <h2>Surat Keterangan Domisili</h2>
  </div>
  <div class="nomor-surat">
    Nomor : {{ $surat->nomor_surat ?? '...................' }}
  </div>

  {{-- ── PEMBUKA ── --}}
  <p class="pembuka">
    Yang bertanda tangan di bawah ini, Ketua RW {{ str_pad($rw->nomor, 3, '0', STR_PAD_LEFT) }}
    Kelurahan {{ $rw->kelurahan }}, Kecamatan {{ $rw->kecamatan }}, Kota Bekasi,
    dengan ini menerangkan bahwa:
  </p>

  {{-- ── DATA WARGA ── --}}
  <div class="data-warga">
    @foreach([
      ['Nama Lengkap',    $warga->nama_lengkap],
      ['NIK',            $warga->nik],
      ['Tempat/Tgl Lahir', $warga->tempat_lahir . ', ' . $warga->tanggal_lahir->translatedFormat('d F Y')],
      ['Jenis Kelamin',  $warga->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan'],
      ['Agama',          $warga->agama],
      ['Pekerjaan',      $warga->pekerjaan ?? '-'],
      ['Alamat',         $warga->alamat ?? 'RT ' . str_pad($rt->nomor,3,'0',STR_PAD_LEFT) . '/RW ' . str_pad($rw->nomor,3,'0',STR_PAD_LEFT) . ', Kel. ' . $rw->kelurahan . ', Kec. ' . $rw->kecamatan . ', Kota Bekasi'],
      ['Status Kawin',   $warga->status_perkawinan],
      ['No. KK',         $warga->no_kk],
    ] as [$label, $value])
    <div class="data-row">
      <div class="data-label">{{ $label }}</div>
      <div class="data-colon">:</div>
      <div class="data-value">{{ $value }}</div>
    </div>
    @endforeach
  </div>

  {{-- ── ISI SURAT ── --}}
  <p class="pembuka">
    Adalah benar-benar warga yang berdomisili dan tercatat sebagai penduduk di
    RT {{ str_pad($rt->nomor,3,'0',STR_PAD_LEFT) }}/RW {{ str_pad($rw->nomor,3,'0',STR_PAD_LEFT) }},
    Kelurahan {{ $rw->kelurahan }}, Kecamatan {{ $rw->kecamatan }}, Kota Bekasi.
  </p>

  <p class="penutup">
    Surat keterangan ini dibuat dengan sebenarnya untuk dipergunakan sebagaimana mestinya,
    yaitu untuk keperluan: <strong>{{ $surat->keperluan }}</strong>.
  </p>

  {{-- ── TANDA TANGAN ── --}}
  <div class="ttd-section">
    <div class="ttd-rt">
      <div class="ttd-label">Mengetahui,</div>
      <div class="ttd-label">Ketua RT {{ str_pad($rt->nomor,3,'0',STR_PAD_LEFT) }}</div>
      @if($ttdRt)
        <img src="{{ $ttdRt }}" class="ttd-img" alt="TTD RT">
      @else
        <div class="ttd-placeholder"></div>
      @endif
      <div class="ttd-nama">({{ $ketuaRt?->name ?? '...........................' }})</div>
    </div>

    <div class="ttd-rw">
      <div class="ttd-label">{{ $rw->kelurahan }}, {{ $tanggalCetak }}</div>
      <div class="ttd-label">Ketua RW {{ str_pad($rw->nomor,3,'0',STR_PAD_LEFT) }}</div>
      @if($ttdRw)
        <img src="{{ $ttdRw }}" class="ttd-img" alt="TTD RW">
      @else
        <div class="ttd-placeholder"></div>
      @endif
      <div class="ttd-nama">({{ $ketuaRw?->name ?? '...........................' }})</div>
    </div>
  </div>

  {{-- ── FOOTER ── --}}
  <div class="doc-footer">
    <div class="doc-footer-left">
      Dokumen ini diterbitkan secara digital melalui SI BEKEN (Sistem Informasi Bekasi Keren)<br>
      Dicetak pada: {{ now()->translatedFormat('d F Y, H:i') }} WIB
    </div>
    <div class="doc-footer-right">
      No. Surat: {{ $surat->nomor_surat ?? '-' }}<br>
      ID Dokumen: {{ $surat->id }}
    </div>
  </div>

</div>
</body>
</html>

{{-- ════════════════════════════════════════════════════════
  BASE TEMPLATE — Untuk jenis surat lainnya dapat di-extend.
  resources/views/pdf/surat/keterangan_umum.blade.php
════════════════════════════════════════════════════════ --}}
{{--
  Template ini sama strukturnya dengan domisili.blade.php
  tetapi isi paragrafnya lebih generik.
  Untuk jenis surat kematian, kelahiran, pindah, usaha —
  buat file terpisah yang @include bagian kop dan ttd,
  dan ganti hanya bagian data_warga + isi surat.

  Contoh untuk surat kematian (resources/views/pdf/surat/kematian.blade.php):

  @include('pdf.surat._kop', compact('rw','rt','logoData'))

  <h2>SURAT KETERANGAN KEMATIAN</h2>

  ... data almarhum dari $surat->data_tambahan ...

  @include('pdf.surat._ttd', compact('ketuaRt','ketuaRw','ttdRt','ttdRw','rw','rt','tanggalCetak'))
--}}
