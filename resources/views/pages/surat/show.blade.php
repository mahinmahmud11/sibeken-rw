@extends('layouts.app')
@section('page-title', 'Detail Surat')

@section('content')
<div class="page" style="max-width:900px">

  <div class="page__header">
    <div class="page__meta">
      <h1 class="page__title">Detail Surat</h1>
      <p class="page__desc">{{ $surat->jenis_surat_label }}</p>
    </div>
    <div class="page__actions">
      <a href="{{ route('surat.index') }}" class="btn btn--ghost">← Kembali</a>
      @if(in_array($surat->status, ['disetujui','selesai']))
        <a href="{{ route('surat.cetak', $surat) }}" class="btn btn--primary" target="_blank">
          ⬇ Download PDF
        </a>
      @endif
    </div>
  </div>

  <div class="grid" style="grid-template-columns:1fr 320px;gap:16px">

    {{-- Konten utama --}}
    <div>

      {{-- Info surat --}}
      <div class="card" style="margin-bottom:16px">
        <div class="card__header">
          <div class="card__title">Informasi Surat</div>
          @php $sc = $surat->status_config @endphp
          <span class="badge badge--{{ $sc['badge'] }} badge--dot">{{ $sc['label'] }}</span>
        </div>
        <div class="card__body">
          <div class="grid grid-cols-2" style="gap:16px">
            @foreach([
              ['Nomor Surat',   $surat->nomor_surat ?? '(Belum terbit)'],
              ['Jenis Surat',   $surat->jenis_surat_label],
              ['Perihal',       $surat->perihal],
              ['Keperluan',     $surat->keperluan],
              ['Tanggal Ajuan', $surat->created_at->translatedFormat('d F Y, H:i')],
              ['Diajukan Oleh', $surat->dibuatOleh?->name ?? '-'],
            ] as [$lbl, $val])
            <div>
              <div style="font-size:var(--text-xs);font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:var(--color-text-secondary);margin-bottom:4px">{{ $lbl }}</div>
              <div style="font-size:var(--text-sm);font-weight:500">{{ $val }}</div>
            </div>
            @endforeach
          </div>

          {{-- Data tambahan (jika ada) --}}
          @if($surat->data_tambahan && count($surat->data_tambahan))
            <div style="margin-top:16px;padding-top:16px;border-top:1px solid var(--color-border)">
              <div style="font-size:var(--text-xs);font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:var(--color-text-secondary);margin-bottom:10px">Data Tambahan</div>
              <div class="grid grid-cols-2" style="gap:10px">
                @foreach($surat->data_tambahan as $key => $val)
                  @if($val)
                  <div>
                    <div style="font-size:var(--text-xs);color:var(--color-text-secondary)">{{ ucwords(str_replace('_', ' ', $key)) }}</div>
                    <div style="font-size:var(--text-sm);font-weight:500">{{ $val }}</div>
                  </div>
                  @endif
                @endforeach
              </div>
            </div>
          @endif

          {{-- Catatan penolakan --}}
          @if($surat->catatan_penolakan)
            <div class="alert alert--danger" style="margin-top:16px">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:2px"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
              <div><strong>Alasan Penolakan:</strong> {{ $surat->catatan_penolakan }}</div>
            </div>
          @endif
        </div>
      </div>

      {{-- Data pemohon --}}
      <div class="card" style="margin-bottom:16px">
        <div class="card__header"><div class="card__title">Data Pemohon</div></div>
        <div class="card__body">
          <div style="display:flex;align-items:center;gap:16px;margin-bottom:16px">
            <div style="width:52px;height:52px;border-radius:50%;background:var(--color-brand);display:flex;align-items:center;justify-content:center;font-family:var(--font-display);font-size:18px;font-weight:700;color:#fff;flex-shrink:0">
              {{ strtoupper(substr($surat->warga->nama_lengkap, 0, 2)) }}
            </div>
            <div>
              <div style="font-size:var(--text-md);font-weight:700">{{ $surat->warga->nama_lengkap }}</div>
              <div style="font-size:var(--text-sm);color:var(--color-text-secondary)">
                NIK {{ $surat->warga->nik }} · RT {{ $surat->warga->rt?->nomor }}
              </div>
            </div>
            <a href="{{ route('warga.show', $surat->warga) }}" class="btn btn--secondary btn--sm" style="margin-left:auto">Lihat Profil</a>
          </div>
          <div class="grid grid-cols-3" style="gap:12px">
            @foreach([
              ['No. KK',           $surat->warga->no_kk],
              ['Tempat, Tgl Lahir', $surat->warga->tempat_lahir . ', ' . $surat->warga->tanggal_lahir->translatedFormat('d M Y')],
              ['Status Kawin',     $surat->warga->status_perkawinan],
              ['Pekerjaan',        $surat->warga->pekerjaan ?? '-'],
              ['Alamat',           $surat->warga->alamat ?? '-'],
            ] as [$lbl, $val])
            <div>
              <div style="font-size:var(--text-xs);color:var(--color-text-secondary);margin-bottom:3px">{{ $lbl }}</div>
              <div style="font-size:var(--text-sm);font-weight:500">{{ $val }}</div>
            </div>
            @endforeach
          </div>
        </div>
      </div>

      {{-- Panel aksi pengurus --}}
      @can('approve', $surat)
        @if($surat->bisaDisetujuiOleh(auth()->user()))
          <div class="card" style="margin-bottom:16px;border:2px solid var(--color-warning)">
            <div class="card__header" style="background:var(--color-warning-bg)">
              <div class="card__title" style="color:var(--color-warning)">⏳ Menunggu Persetujuan Anda</div>
            </div>
            <div class="card__body">
              <p style="font-size:var(--text-sm);color:var(--color-text-secondary);margin-bottom:16px">
                Surat ini menunggu tindakan dari Anda sebagai
                <strong>{{ auth()->user()->role_label }}</strong>.
                Tinjau data pemohon sebelum mengambil keputusan.
              </p>
              <div style="display:flex;gap:10px">
                {{-- Setujui --}}
                <form method="POST" action="{{ route('surat.setujui', $surat) }}" style="flex:1">
                  @csrf
                  <button type="submit" class="btn btn--success w-full"
                    onclick="return confirm('Setujui surat ini?')">
                    ✓ Setujui
                  </button>
                </form>
                {{-- Tolak --}}
                <button type="button" class="btn btn--danger" style="flex:1"
                  onclick="document.getElementById('modal-tolak').style.display='flex'">
                  ✕ Tolak
                </button>
              </div>
            </div>
          </div>
        @endif
      @endcan

    </div>

    {{-- Sidebar: Timeline + TTD --}}
    <div>

      {{-- Timeline workflow --}}
      <div class="card" style="margin-bottom:16px">
        <div class="card__header"><div class="card__title">Status Permohonan</div></div>
        <div class="card__body" style="padding:16px">
          @php
            $steps = [
              [
                'label'  => 'Surat Diajukan',
                'sub'    => $surat->created_at->translatedFormat('d M Y, H:i'),
                'done'   => true,
                'active' => $surat->status === 'menunggu',
              ],
              [
                'label'  => 'Persetujuan Ketua RT',
                'sub'    => $surat->disetujuiKetuaRt
                              ? ($surat->disetujuiKetuaRt->name . ' · ' . $surat->disetujui_rt_at?->translatedFormat('d M Y'))
                              : 'Menunggu',
                'done'   => $surat->rtSudahSetujui(),
                'active' => $surat->status === 'menunggu' && !$surat->rtSudahSetujui(),
              ],
              [
                'label'  => 'Persetujuan Ketua RW',
                'sub'    => $surat->disetujuiKetuaRw
                              ? ($surat->disetujuiKetuaRw->name . ' · ' . $surat->disetujui_rw_at?->translatedFormat('d M Y'))
                              : 'Menunggu',
                'done'   => $surat->rwSudahSetujui(),
                'active' => $surat->status === 'diproses',
              ],
              [
                'label'  => 'Nomor Surat Terbit',
                'sub'    => $surat->nomor_surat ?? 'Belum terbit',
                'done'   => !is_null($surat->nomor_surat),
                'active' => false,
              ],
              [
                'label'  => 'Siap Diunduh',
                'sub'    => $surat->status === 'selesai' ? 'Surat tersedia' : 'Menunggu',
                'done'   => in_array($surat->status, ['disetujui','selesai']),
                'active' => false,
              ],
            ];

            if ($surat->status === 'ditolak') {
              $steps = array_slice($steps, 0, 1);
              $steps[] = ['label'=>'Surat Ditolak','sub'=>'Lihat alasan di atas','done'=>false,'active'=>false,'error'=>true];
            }
          @endphp

          <div style="position:relative;padding-left:24px">
            @foreach($steps as $i => $step)
              @php
                $isLast  = $i === count($steps) - 1;
                $isError = $step['error'] ?? false;
                $color   = $isError ? 'var(--color-danger)'
                         : ($step['done'] ? 'var(--color-success)' : ($step['active'] ? 'var(--color-warning)' : 'var(--color-border-strong)'));
              @endphp
              <div style="position:relative;{{ !$isLast ? 'padding-bottom:20px' : '' }}">
                {{-- Vertical line --}}
                @if(!$isLast)
                  <div style="position:absolute;left:-16px;top:20px;width:2px;height:calc(100% - 4px);background:{{ $step['done'] ? 'var(--color-success)' : 'var(--color-border)' }}"></div>
                @endif
                {{-- Dot --}}
                <div style="
                  position:absolute;left:-20px;top:4px;
                  width:10px;height:10px;border-radius:50%;
                  background:{{ $color }};
                  {{ $step['active'] ? 'box-shadow:0 0 0 3px rgba(255,176,0,0.25)' : '' }}
                "></div>
                {{-- Content --}}
                <div style="font-size:var(--text-sm);font-weight:{{ $step['done'] || $step['active'] ? '600' : '400' }};color:{{ $isError ? 'var(--color-danger)' : ($step['done'] || $step['active'] ? 'var(--color-text-primary)' : 'var(--color-text-tertiary)') }}">
                  {{ $step['label'] }}
                </div>
                <div style="font-size:var(--text-xs);color:var(--color-text-secondary);margin-top:2px">
                  {{ $step['sub'] }}
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>

      {{-- TTD Digital --}}
      @can('approve', $surat)
        @if(in_array($surat->status, ['diproses','disetujui']))
        <div class="card">
          <div class="card__header"><div class="card__title">Tanda Tangan Digital</div></div>
          <div class="card__body">
            <p style="font-size:var(--text-xs);color:var(--color-text-secondary);margin-bottom:12px">
              Gambar tanda tangan akan disematkan ke dokumen PDF.
            </p>

            {{-- Status TTD --}}
            <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:14px">
              <div style="display:flex;justify-content:space-between;align-items:center;font-size:var(--text-sm)">
                <span>TTD Ketua RT</span>
                @if($surat->ttd_ketua_rt_path)
                  <span class="badge badge--success">✓ Ada</span>
                @else
                  <span class="badge badge--neutral">Belum</span>
                @endif
              </div>
              <div style="display:flex;justify-content:space-between;align-items:center;font-size:var(--text-sm)">
                <span>TTD Ketua RW</span>
                @if($surat->ttd_ketua_rw_path)
                  <span class="badge badge--success">✓ Ada</span>
                @else
                  <span class="badge badge--neutral">Belum</span>
                @endif
              </div>
            </div>

            {{-- Canvas TTD --}}
            <div style="border:1.5px solid var(--color-border-strong);border-radius:var(--radius-md);overflow:hidden;margin-bottom:10px;background:#fafafa">
              <canvas id="ttd-canvas" width="280" height="120"
                style="display:block;cursor:crosshair;touch-action:none"
                aria-label="Area tanda tangan"></canvas>
            </div>

            <div style="display:flex;gap:8px;margin-bottom:12px">
              <button type="button" class="btn btn--ghost btn--sm" id="btn-clear-ttd" style="flex:1">Hapus</button>
            </div>

            <form method="POST" action="{{ route('surat.ttd', $surat) }}" id="form-ttd">
              @csrf
              <input type="hidden" name="ttd_data" id="ttd-data">
              <input type="hidden" name="role" value="{{ auth()->user()->hasRole('ketua_rt') ? 'ketua_rt' : 'ketua_rw' }}">
              <button type="submit" class="btn btn--primary w-full" id="btn-simpan-ttd">
                Simpan Tanda Tangan
              </button>
            </form>
          </div>
        </div>
        @endif
      @endcan

    </div>
  </div>

</div>

{{-- Modal Tolak --}}
<div id="modal-tolak" class="modal-backdrop" style="display:none">
  <div class="modal">
    <div class="modal__header">
      <h2 class="modal__title">Tolak Pengajuan Surat</h2>
      <button class="modal__close" onclick="document.getElementById('modal-tolak').style.display='none'">✕</button>
    </div>
    <form method="POST" action="{{ route('surat.tolak', $surat) }}">
      @csrf
      <div class="modal__body">
        <div class="alert alert--warning" style="margin-bottom:16px">
          Penolakan akan memberitahu pemohon via notifikasi. Pastikan alasan jelas dan konstruktif.
        </div>
        <div class="form-group">
          <label class="form-label form-label--required">Alasan Penolakan</label>
          <textarea name="catatan_penolakan" class="form-control" rows="4" required minlength="10"
            placeholder="Jelaskan alasan penolakan secara jelas, agar pemohon dapat melengkapi persyaratan..."></textarea>
          <div class="form-hint">Minimal 10 karakter.</div>
        </div>
      </div>
      <div class="modal__footer">
        <button type="button" class="btn btn--ghost" onclick="document.getElementById('modal-tolak').style.display='none'">Batal</button>
        <button type="submit" class="btn btn--danger">Tolak Surat</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
// ── TTD Canvas ─────────────────────────────────────────────
(function() {
  const canvas = document.getElementById('ttd-canvas');
  if (!canvas) return;

  const ctx    = canvas.getContext('2d');
  let drawing  = false;
  let lastX    = 0, lastY = 0;

  ctx.strokeStyle = '#1565C0';
  ctx.lineWidth   = 2;
  ctx.lineCap     = 'round';
  ctx.lineJoin    = 'round';

  function getPos(e) {
    const rect = canvas.getBoundingClientRect();
    const scaleX = canvas.width  / rect.width;
    const scaleY = canvas.height / rect.height;
    if (e.touches) {
      return {
        x: (e.touches[0].clientX - rect.left) * scaleX,
        y: (e.touches[0].clientY - rect.top)  * scaleY,
      };
    }
    return {
      x: (e.clientX - rect.left) * scaleX,
      y: (e.clientY - rect.top)  * scaleY,
    };
  }

  function startDraw(e) {
    e.preventDefault();
    drawing = true;
    const pos = getPos(e);
    lastX = pos.x; lastY = pos.y;
    ctx.beginPath();
    ctx.moveTo(lastX, lastY);
  }

  function draw(e) {
    if (!drawing) return;
    e.preventDefault();
    const pos = getPos(e);
    ctx.lineTo(pos.x, pos.y);
    ctx.stroke();
    lastX = pos.x; lastY = pos.y;
  }

  function stopDraw() { drawing = false; }

  canvas.addEventListener('mousedown',  startDraw);
  canvas.addEventListener('mousemove',  draw);
  canvas.addEventListener('mouseup',    stopDraw);
  canvas.addEventListener('mouseleave', stopDraw);
  canvas.addEventListener('touchstart', startDraw, { passive: false });
  canvas.addEventListener('touchmove',  draw,      { passive: false });
  canvas.addEventListener('touchend',   stopDraw);

  document.getElementById('btn-clear-ttd').addEventListener('click', function() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
  });

  document.getElementById('form-ttd').addEventListener('submit', function(e) {
    const dataUrl = canvas.toDataURL('image/png');
    // Cek apakah canvas kosong (semua pixel transparan)
    const blank = document.createElement('canvas');
    blank.width  = canvas.width;
    blank.height = canvas.height;
    if (dataUrl === blank.toDataURL('image/png')) {
      e.preventDefault();
      alert('Silakan buat tanda tangan terlebih dahulu.');
      return;
    }
    document.getElementById('ttd-data').value = dataUrl;
  });
})();
</script>
@endpush
@endsection
