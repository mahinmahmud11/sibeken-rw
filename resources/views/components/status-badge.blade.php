@props(['status', 'model' => 'surat'])

@php
  $map = [
    'surat' => [
      'menunggu'   => ['type' => 'warning',  'label' => 'Menunggu'],
      'diproses'   => ['type' => 'info',     'label' => 'Diproses'],
      'disetujui'  => ['type' => 'success',  'label' => 'Disetujui'],
      'selesai'    => ['type' => 'success',  'label' => 'Selesai'],
      'ditolak'    => ['type' => 'danger',   'label' => 'Ditolak'],
    ],
    'pengaduan' => [
      'baru'              => ['type' => 'warning', 'label' => 'Baru'],
      'ditindaklanjuti'   => ['type' => 'info',    'label' => 'Ditindaklanjuti'],
      'selesai'           => ['type' => 'success', 'label' => 'Selesai'],
      'ditolak'           => ['type' => 'danger',  'label' => 'Ditolak'],
    ],
    'warga' => [
      'terverifikasi' => ['type' => 'success', 'label' => 'Terverifikasi'],
      'belum'         => ['type' => 'warning', 'label' => 'Belum Verifikasi'],
      'tidak_aktif'   => ['type' => 'neutral', 'label' => 'Tidak Aktif'],
    ],
    'bansos' => [
      'disiapkan'   => ['type' => 'info',    'label' => 'Disiapkan'],
      'aktif'       => ['type' => 'success', 'label' => 'Aktif'],
      'disalurkan'  => ['type' => 'neutral', 'label' => 'Disalurkan'],
      'selesai'     => ['type' => 'neutral', 'label' => 'Selesai'],
    ],
  ];

  $cfg = $map[$model][$status] ?? ['type' => 'neutral', 'label' => $status];
@endphp

<span class="badge badge--{{ $cfg['type'] }} badge--dot">{{ $cfg['label'] }}</span>
