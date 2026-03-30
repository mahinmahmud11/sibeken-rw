@extends('layouts.app')
@section('page-title', 'Detail Warga: ' . $warga->nama_lengkap)

@section('content')
<div class="page">
    <div class="page__header">
        <div class="page__meta">
            <div style="display:flex;align-items:center;gap:12px;margin-bottom:8px">
                <a href="{{ route('warga.index') }}" class="btn btn--ghost btn--sm">← Kembali</a>
                <span class="badge badge--{{ $warga->status_verifikasi_label['badge'] }} badge--dot">
                    {{ $warga->status_verifikasi_label['label'] }}
                </span>
            </div>
            <h1 class="page__title">{{ $warga->nama_lengkap }}</h1>
            <p class="page__desc">NIK: {{ $warga->nik }} · No. KK: {{ $warga->no_kk }}</p>
        </div>
        <div class="page__actions">
            @can('update', $warga)
                <a href="{{ route('warga.edit', $warga) }}" class="btn btn--secondary">Edit Data</a>
            @endcan
            @can('verify', $warga)
                <button class="btn btn--primary" onclick="document.getElementById('modal-verifikasi').style.display='flex'">
                    Verifikasi Data
                </button>
            @endcan
        </div>
    </div>

    <div class="grid" style="grid-template-columns: 1fr 340px; gap: 20px;">
        {{-- Main Info --}}
        <div style="display:flex;flex-direction:column;gap:20px">
            <div class="card">
                <div class="card__header"><div class="card__title">Informasi Data Diri</div></div>
                <div class="card__body">
                    <div class="grid grid-cols-2" style="gap:16px">
                        @foreach([
                            ['Tempat, Tgl Lahir', $warga->tempat_lahir . ', ' . $warga->tanggal_lahir?->translatedFormat('d F Y')],
                            ['Jenis Kelamin', $warga->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan'],
                            ['Agama', $warga->agama],
                            ['Status Kawin', $warga->status_perkawinan],
                            ['Pekerjaan', $warga->pekerjaan ?? '—'],
                            ['Pendidikan', $warga->pendidikan ?? '—'],
                            ['Gol. Darah', $warga->golongan_darah ?? '—'],
                            ['BPJS Kesehatan', $warga->bpjs_kesehatan ? 'Aktif (' . $warga->no_bpjs_kesehatan . ')' : 'Tidak memiliki'],
                        ] as [$lbl, $val])
                            <div class="info-group">
                                <div style="font-size:var(--text-xs);color:var(--color-text-tertiary);text-transform:uppercase;margin-bottom:4px">
                                    {{ $lbl }}
                                </div>
                                <div style="font-weight:600;color:var(--color-text-primary)">{{ $val }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card__header"><div class="card__title">Domisili & Keluarga</div></div>
                <div class="card__body">
                    <div class="grid grid-cols-2" style="gap:16px">
                        @foreach([
                            ['Alamat', $warga->alamat ?? '—'],
                            ['RT / RW', 'RT ' . $warga->rt?->nomor . ' / RW ' . auth()->user()->rw?->nomor],
                            ['Status Domisili', ucfirst($warga->status_domisili)],
                            ['Status Keluarga', $warga->is_kepala_keluarga ? 'Kepala Keluarga' : ($warga->status_dalam_keluarga ?? 'Anggota')],
                        ] as [$lbl, $val])
                            <div class="info-group">
                                <div style="font-size:var(--text-xs);color:var(--color-text-tertiary);text-transform:uppercase;margin-bottom:4px">
                                    {{ $lbl }}
                                </div>
                                <div style="font-weight:600;color:var(--color-text-primary)">{{ $val }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div style="display:flex;flex-direction:column;gap:20px">
            <div class="card">
                <div class="card__header"><div class="card__title">Dokumen Pendukung</div></div>
                <div class="card__body" style="display:flex;flex-direction:column;gap:12px">
                    @foreach([
                        ['KTP', $warga->ktp_path],
                        ['Kartu Keluarga', $warga->kk_path],
                        ['Foto Diri', $warga->foto_path],
                    ] as [$lbl, $path])
                        <div style="display:flex;align-items:center;justify-content:space-between;padding:10px;background:var(--color-bg);border:1px solid var(--color-border);border-radius:var(--radius-md)">
                            <span style="font-size:var(--text-sm);font-weight:600">{{ $lbl }}</span>
                            @if($path)
                                <a href="{{ Storage::disk('private')->url($path) }}" target="_blank" class="btn btn--ghost btn--xs">Lihat</a>
                            @else
                                <span style="font-size:var(--text-xs);color:var(--color-danger)">Belum ada</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card">
                <div class="card__header"><div class="card__title">Riwayat Aktivitas</div></div>
                <div class="card__body" style="padding:0">
                    <div style="padding:16px;font-size:var(--text-sm);color:var(--color-text-secondary);text-align:center">
                        Fitur riwayat aktivitas sedang dalam pengembangan.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Verifikasi --}}
<div id="modal-verifikasi" class="modal-backdrop" style="display:none">
    <div class="modal">
        <div class="modal__header">
            <h2 class="modal__title">Verifikasi Data Warga</h2>
            <button class="modal__close" onclick="document.getElementById('modal-verifikasi').style.display='none'">✕</button>
        </div>
        <form action="{{ route('warga.verify', $warga) }}" method="POST">
            @csrf
            <div class="modal__body">
                <div class="form-group">
                    <label class="form-label">Tentukan Status</label>
                    <select name="status" class="form-control" required>
                        <option value="terverifikasi">Terverifikasi</option>
                        <option value="ditolak">Ditolak (Butuh Perbaikan)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Catatan (Opsional)</label>
                    <textarea name="catatan" class="form-control" rows="3" placeholder="Alasan jika ditolak..."></textarea>
                </div>
            </div>
            <div class="modal__footer">
                <button type="button" class="btn btn--ghost" onclick="document.getElementById('modal-verifikasi').style.display='none'">Batal</button>
                <button type="submit" class="btn btn--primary">Simpan Verifikasi</button>
            </div>
        </form>
    </div>
</div>
@endsection
