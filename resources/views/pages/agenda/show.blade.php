@extends('layouts.app')
@section('page-title', $agenda->judul)

@section('content')
<div class="page" style="max-width:860px">

  <div class="page__header">
    <div class="page__meta">
      <h1 class="page__title">{{ $agenda->judul }}</h1>
      @php $kc = $agenda->kategori_config; $sc = $agenda->status_config; @endphp
      <div style="display:flex;gap:8px;margin-top:4px">
        <span class="badge badge--{{ $kc['badge'] }}">{{ $kc['icon'] }} {{ $kc['label'] }}</span>
        <span class="badge badge--{{ $sc['badge'] }}">{{ $sc['label'] }}</span>
        @if($agenda->is_wajib_hadir)<span class="badge badge--danger">⚠ Wajib Hadir</span>@endif
      </div>
    </div>
    <div class="page__actions">
      <a href="{{ route('agenda.index') }}" class="btn btn--ghost">← Kembali</a>
      @can('pengurus-rw')
        @if($agenda->status === 'draft')
          <form method="POST" action="{{ route('agenda.publish', $agenda) }}">
            @csrf
            <button type="submit" class="btn btn--primary">Publikasikan</button>
          </form>
        @endif
        <a href="{{ route('agenda.edit', $agenda) }}" class="btn btn--secondary">Edit</a>
      @endcan
    </div>
  </div>

  <div class="grid" style="grid-template-columns:1fr 280px;gap:16px">

    {{-- Konten --}}
    <div>
      <div class="card" style="margin-bottom:16px">
        <div class="card__body">
          <div class="grid grid-cols-2" style="gap:16px;margin-bottom:16px">
            @foreach([
              ['Tanggal Mulai',   $agenda->tanggal_mulai->translatedFormat('l, d F Y — H:i') . ' WIB'],
              ['Tanggal Selesai', $agenda->tanggal_selesai->translatedFormat('l, d F Y — H:i') . ' WIB'],
              ['Lokasi',         $agenda->lokasi ?? '—'],
              ['Target Peserta', $agenda->rt ? 'RT '.$agenda->rt->nomor : 'Semua Warga RW'],
              ['Dibuat oleh',    $agenda->dibuatOleh?->name ?? '—'],
              ['Peserta Hadir',  $agenda->peserta->where('status','hadir')->count() . ' orang'],
            ] as [$lbl, $val])
              <div>
                <div style="font-size:var(--text-xs);font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:var(--color-text-secondary);margin-bottom:4px">{{ $lbl }}</div>
                <div style="font-size:var(--text-sm);font-weight:600">{{ $val }}</div>
              </div>
            @endforeach
          </div>

          @if($agenda->deskripsi)
            <div style="border-top:1px solid var(--color-border);padding-top:16px">
              <div style="font-size:var(--text-xs);font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:var(--color-text-secondary);margin-bottom:10px">Deskripsi</div>
              <div style="font-size:var(--text-sm);line-height:1.8;white-space:pre-line">{{ $agenda->deskripsi }}</div>
            </div>
          @endif
        </div>
      </div>

      {{-- Absensi (pengurus saja) --}}
      @can('pengurus-rw')
        @if($agenda->status === 'published' || $agenda->status === 'selesai')
        <div class="card">
          <div class="card__header">
            <div class="card__title">Absensi Peserta</div>
            <span class="badge badge--info">{{ $agenda->peserta->count() }} tercatat</span>
          </div>
          <div class="card__body">
            <form method="POST" action="{{ route('agenda.absensi', $agenda) }}" style="display:flex;gap:10px;margin-bottom:16px">
              @csrf
              <div style="flex:1;position:relative">
                <input type="text" id="absensi-warga-search" placeholder="Ketik nama atau NIK warga..."
                  class="form-control" autocomplete="off">
                <input type="hidden" name="warga_id" id="absensi-warga-id">
              </div>
              <select name="status" class="form-control" style="width:160px">
                <option value="hadir">✓ Hadir</option>
                <option value="izin">📝 Izin</option>
                <option value="tidak_hadir">✕ Tidak Hadir</option>
              </select>
              <button type="submit" class="btn btn--primary">Catat</button>
            </form>

            @if($agenda->peserta->isNotEmpty())
              <div class="table-wrap">
                <table>
                  <thead><tr><th>Warga</th><th>RT</th><th>Status</th><th>Waktu</th></tr></thead>
                  <tbody>
                    @foreach($agenda->peserta->sortBy('warga.nama_lengkap') as $p)
                      <tr>
                        <td style="font-weight:600;font-size:var(--text-sm)">{{ $p->warga?->nama_lengkap }}</td>
                        <td>RT {{ $p->warga?->rt?->nomor }}</td>
                        <td>
                          @php $badges = ['hadir'=>'success','izin'=>'warning','tidak_hadir'=>'danger']; @endphp
                          <span class="badge badge--{{ $badges[$p->status] ?? 'neutral' }}">
                            {{ ucfirst(str_replace('_',' ',$p->status)) }}
                          </span>
                        </td>
                        <td style="font-size:var(--text-xs);color:var(--color-text-secondary)">
                          {{ $p->hadir_at ? \Carbon\Carbon::parse($p->hadir_at)->format('H:i') : '—' }}
                        </td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            @else
              <div style="text-align:center;padding:20px;color:var(--color-text-secondary);font-size:var(--text-sm)">
                Belum ada absensi yang dicatat.
              </div>
            @endif
          </div>
        </div>
        @endif
      @endcan
    </div>

    {{-- Sidebar countdown --}}
    <div>
      <div class="card" style="margin-bottom:16px;text-align:center;overflow:hidden">
        @if($agenda->tanggal_mulai->isFuture())
          <div style="background:linear-gradient(135deg,var(--prim-blue-700),var(--prim-teal-600));padding:20px;color:#fff">
            <div style="font-size:var(--text-xs);opacity:.75;margin-bottom:4px;font-weight:700;text-transform:uppercase;letter-spacing:.07em">Mulai dalam</div>
            <div id="countdown" style="font-family:var(--font-display);font-size:var(--text-2xl);font-weight:800;line-height:1.2">
              {{ $agenda->tanggal_mulai->diffForHumans() }}
            </div>
          </div>
          <div style="padding:14px;font-size:var(--text-sm);color:var(--color-text-secondary)">
            {{ $agenda->tanggal_mulai->translatedFormat('l, d F Y') }}<br>
            {{ $agenda->tanggal_mulai->format('H:i') }} WIB
          </div>
        @elseif($agenda->tanggal_selesai->isFuture())
          <div style="background:var(--color-success);padding:16px;color:#fff">
            <div style="font-size:var(--text-sm);font-weight:700">🔴 Sedang Berlangsung</div>
          </div>
        @else
          <div style="padding:20px;color:var(--color-text-secondary);font-size:var(--text-sm)">
            <div style="font-size:24px;margin-bottom:8px">✅</div>
            Kegiatan telah selesai
          </div>
        @endif
      </div>

      {{-- Statistik peserta --}}
      @if($agenda->peserta->isNotEmpty())
        <div class="card">
          <div class="card__header"><div class="card__title">Rekapitulasi</div></div>
          <div class="card__body" style="padding:12px 16px">
            @foreach([
              ['Hadir',       $agenda->peserta->where('status','hadir')->count(),       'var(--color-success)'],
              ['Izin',        $agenda->peserta->where('status','izin')->count(),         'var(--color-warning)'],
              ['Tidak Hadir', $agenda->peserta->where('status','tidak_hadir')->count(),  'var(--color-danger)'],
            ] as [$lbl, $val, $color])
              <div style="display:flex;justify-content:space-between;align-items:center;padding:7px 0;border-bottom:1px solid var(--color-border);font-size:var(--text-sm)">
                <span style="color:var(--color-text-secondary)">{{ $lbl }}</span>
                <span style="font-weight:700;color:{{ $color }}">{{ $val }}</span>
              </div>
            @endforeach
          </div>
        </div>
      @endif
    </div>

  </div>
</div>

@push('scripts')
<script>
// Autocomplete absensi warga
(function() {
  const input = document.getElementById('absensi-warga-search');
  if (!input) return;
  let timer;
  input.addEventListener('input', function() {
    clearTimeout(timer);
    if (this.value.length < 2) return;
    timer = setTimeout(async () => {
      const res  = await fetch(`/api/warga/autocomplete?q=${encodeURIComponent(this.value)}`);
      const data = await res.json();
      // Simple datalist
      let dl = document.getElementById('warga-datalist');
      if (!dl) { dl = document.createElement('datalist'); dl.id = 'warga-datalist'; document.body.appendChild(dl); input.setAttribute('list','warga-datalist'); }
      dl.innerHTML = data.map(w => `<option value="${w.text}" data-id="${w.id}">`).join('');
    }, 300);
  });
  input.addEventListener('change', function() {
    const dl   = document.getElementById('warga-datalist');
    const opts = dl?.querySelectorAll('option');
    opts?.forEach(o => {
      if (o.value === this.value) {
        document.getElementById('absensi-warga-id').value = o.dataset.id;
      }
    });
  });
})();
</script>
@endpush
@endsection
