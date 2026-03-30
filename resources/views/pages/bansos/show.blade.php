@extends('layouts.app')
@section('page-title', $banso->nama)

@section('content')
<div class="page">

  <div class="page__header">
    <div class="page__meta">
      <h1 class="page__title">{{ $banso->nama }}</h1>
      @php $sc = $banso->status_config; $tc = $banso->tipe_config; @endphp
      <div style="display:flex;align-items:center;gap:8px;margin-top:4px">
        <span class="badge badge--{{ $sc['badge'] }} badge--dot">{{ $sc['label'] }}</span>
        <span class="badge badge--neutral">{{ $tc['icon'] }} {{ $tc['label'] }}</span>
      </div>
    </div>
    <div class="page__actions">
      <a href="{{ route('bansos.index') }}" class="btn btn--ghost">← Kembali</a>
      <a href="{{ route('bansos.export', $banso) }}" class="btn btn--secondary">
        ⬇ Export Excel
      </a>
      @if(!in_array($banso->status, ['disalurkan','selesai']))
        <form method="POST" action="{{ route('bansos.salurkan', $banso) }}" id="form-salurkan-semua">
          @csrf
          <input type="hidden" name="salurkan_semua" value="1">
          <button type="submit" class="btn btn--success"
            onclick="return confirm('Tandai SEMUA penerima yang belum sebagai sudah menerima bantuan?')">
            ✅ Salurkan Semua
          </button>
        </form>
      @endif
    </div>
  </div>

  {{-- Stats progress --}}
  <div class="grid grid-cols-4" style="gap:12px;margin-bottom:20px">
    @foreach([
      ['Total Penerima',   $stats['total'],      'var(--color-brand)'],
      ['Sudah Disalurkan', $stats['disalurkan'],  'var(--color-success)'],
      ['Belum Disalurkan', $stats['belum'],       'var(--color-warning)'],
      ['Progress',         $stats['persen'].'%',  $stats['persen'] >= 100 ? 'var(--color-success)' : 'var(--prim-teal-700)'],
    ] as [$label, $val, $color])
      <div class="stat-card">
        <div class="stat-card__label">{{ $label }}</div>
        <div class="stat-card__value" style="color:{{ $color }}">{{ $val }}</div>
      </div>
    @endforeach
  </div>

  <div class="grid" style="grid-template-columns:1fr 300px;gap:16px">

    {{-- Daftar penerima --}}
    <div>
      <div class="card">
        <div class="card__header">
          <div>
            <div class="card__title">Daftar Penerima</div>
            <div class="card__subtitle">{{ number_format($stats['total']) }} warga terdaftar</div>
          </div>
          <div class="card__actions">
            <button class="btn btn--primary btn--sm"
              onclick="document.getElementById('modal-tambah').style.display='flex'">
              + Tambah Penerima
            </button>
          </div>
        </div>

        {{-- Filter penerima --}}
        <div style="padding:12px 16px;border-bottom:1px solid var(--color-border);display:flex;gap:8px;flex-wrap:wrap">
          <form method="GET" style="display:contents">
            <div style="display:flex;align-items:center;gap:8px;background:var(--color-bg);border:1px solid var(--color-border-strong);border-radius:var(--radius-md);padding:6px 12px;flex:1;min-width:180px">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="var(--color-text-tertiary)" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
              <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama atau NIK..."
                style="border:none;background:transparent;font-size:var(--text-sm);outline:none;width:100%;font-family:var(--font-body)">
            </div>
            <select name="disalurkan" class="form-control" style="width:160px" onchange="this.form.submit()">
              <option value="">Semua Status</option>
              <option value="1" @selected(request('disalurkan')==='1')>Sudah Disalurkan</option>
              <option value="0" @selected(request('disalurkan')==='0')>Belum Disalurkan</option>
            </select>
            <select name="rt_id" class="form-control" style="width:110px" onchange="this.form.submit()">
              <option value="">Semua RT</option>
              @foreach($rts as $rt)
                <option value="{{ $rt->id }}" @selected(request('rt_id')==$rt->id)>RT {{ $rt->nomor }}</option>
              @endforeach
            </select>
          </form>
        </div>

        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>
                  <input type="checkbox" id="select-all" style="width:14px;height:14px;accent-color:var(--color-brand)"
                    title="Pilih semua">
                </th>
                <th>Penerima</th>
                <th>NIK</th>
                <th>RT</th>
                <th>Status Bantuan</th>
                <th>Waktu Disalurkan</th>
                <th style="width:1%">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse($penerima as $p)
                @php $pivot = $p->pivot; @endphp
                <tr>
                  <td>
                    @if(!$pivot->is_disalurkan)
                      <input type="checkbox" class="row-check" value="{{ $p->id }}"
                        style="width:14px;height:14px;accent-color:var(--color-brand)">
                    @else
                      <span style="color:var(--color-success)">✓</span>
                    @endif
                  </td>
                  <td>
                    <div style="font-weight:600;font-size:var(--text-sm)">{{ $p->nama_lengkap }}</div>
                    @if($pivot->catatan)
                      <div style="font-size:var(--text-xs);color:var(--color-text-secondary)">{{ $pivot->catatan }}</div>
                    @endif
                  </td>
                  <td style="font-family:monospace;font-size:var(--text-xs)">{{ $p->nik }}</td>
                  <td>RT {{ $p->rt?->nomor }}</td>
                  <td>
                    @if($pivot->is_disalurkan)
                      <span class="badge badge--success">✓ Diterima</span>
                    @else
                      <span class="badge badge--warning badge--dot">Belum</span>
                    @endif
                  </td>
                  <td style="font-size:var(--text-xs);color:var(--color-text-secondary)">
                    {{ $pivot->disalurkan_at ? \Carbon\Carbon::parse($pivot->disalurkan_at)->translatedFormat('d M Y, H:i') : '—' }}
                  </td>
                  <td>
                    <div style="display:flex;gap:4px">
                      @if(!$pivot->is_disalurkan)
                        <form method="POST" action="{{ route('bansos.salurkan', $banso) }}">
                          @csrf
                          <input type="hidden" name="warga_ids[]" value="{{ $p->id }}">
                          <button type="submit" class="btn btn--success btn--sm">✓</button>
                        </form>
                      @endif
                      <form method="POST" action="{{ route('bansos.penerima.destroy', [$banso, $p]) }}">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn--ghost btn--sm"
                          onclick="return confirm('Hapus dari daftar penerima?')"
                          title="Hapus penerima">✕</button>
                      </form>
                    </div>
                  </td>
                </tr>
              @empty
                <tr><td colspan="7" style="padding:0">
                  <div class="empty-state" style="padding:32px">
                    <div class="empty-state__icon">👥</div>
                    <div class="empty-state__title">Belum ada penerima</div>
                    <p class="empty-state__desc">Tambahkan warga yang berhak menerima bantuan.</p>
                  </div>
                </td></tr>
              @endforelse
            </tbody>
          </table>
        </div>

        {{-- Bulk salurkan --}}
        <div class="card__footer" style="display:flex;align-items:center;justify-content:space-between">
          <span>{{ $penerima->firstItem() ?? 0 }}–{{ $penerima->lastItem() ?? 0 }} dari {{ $stats['total'] }} penerima</span>
          <div style="display:flex;align-items:center;gap:10px">
            <span id="selected-count" style="font-size:var(--text-xs);color:var(--color-text-secondary);display:none">
              <span id="count-num">0</span> dipilih
            </span>
            <form method="POST" action="{{ route('bansos.salurkan', $banso) }}" id="form-bulk">
              @csrf
              <div id="bulk-inputs"></div>
              <button type="submit" id="btn-bulk" class="btn btn--success btn--sm" style="display:none"
                onclick="return confirm('Salurkan bantuan ke warga yang dipilih?')">
                ✓ Salurkan Terpilih
              </button>
            </form>
          </div>
        </div>
        <div style="padding:0 16px 8px">{{ $penerima->links('vendor.pagination.simple') }}</div>
      </div>
    </div>

    {{-- Sidebar: info program --}}
    <div>
      <div class="card" style="margin-bottom:16px">
        <div class="card__header"><div class="card__title">Info Program</div></div>
        <div class="card__body" style="padding:12px 16px">
          @foreach([
            ['Tipe',          $banso->tipe_config['icon'].' '.$banso->tipe_config['label']],
            ['Sumber Dana',   $banso->sumber_dana ?? '—'],
            ['Mulai',         $banso->tanggal_mulai->translatedFormat('d F Y')],
            ['Selesai',       $banso->tanggal_selesai->translatedFormat('d F Y')],
            ['Target',        $banso->target_penerima ? number_format($banso->target_penerima).' orang' : '—'],
            ['Nilai/Penerima', $banso->nilai_per_penerima ? 'Rp '.number_format($banso->nilai_per_penerima,0,',','.') : '—'],
            ['Total Nilai',   $banso->nilai_per_penerima ? 'Rp '.number_format($banso->nilai_total,0,',','.') : '—'],
            ['Dibuat Oleh',   $banso->dibuatOleh?->name ?? '—'],
          ] as [$lbl, $val])
            <div style="display:flex;justify-content:space-between;align-items:flex-start;padding:7px 0;border-bottom:1px solid var(--color-border);font-size:var(--text-sm)">
              <span style="color:var(--color-text-secondary);flex-shrink:0;margin-right:8px">{{ $lbl }}</span>
              <span style="font-weight:600;text-align:right">{{ $val }}</span>
            </div>
          @endforeach
        </div>
      </div>

      {{-- Update status --}}
      @if(!in_array($banso->status, ['selesai']))
        <div class="card">
          <div class="card__header"><div class="card__title">Ubah Status</div></div>
          <div class="card__body">
            <form method="POST" action="{{ route('bansos.update', $banso) }}">
              @csrf @method('PUT')
              <div class="form-group">
                <select name="status" class="form-control">
                  @foreach(\App\Models\BansosProgram::STATUS as $v => $cfg)
                    <option value="{{ $v }}" @selected($banso->status === $v)>{{ $cfg['label'] }}</option>
                  @endforeach
                </select>
              </div>
              <button type="submit" class="btn btn--primary w-full">Perbarui Status</button>
            </form>
          </div>
        </div>
      @endif
    </div>
  </div>
</div>

{{-- Modal tambah penerima --}}
<div id="modal-tambah" class="modal-backdrop" style="display:none">
  <div class="modal modal--lg">
    <div class="modal__header">
      <h2 class="modal__title">Tambah Penerima Bantuan</h2>
      <button class="modal__close" onclick="document.getElementById('modal-tambah').style.display='none'">✕</button>
    </div>
    <form method="POST" action="{{ route('bansos.penerima.store', $banso) }}" id="form-tambah-penerima">
      @csrf
      <div class="modal__body">
        <div class="alert alert--info" style="margin-bottom:16px">
          Cari dan pilih warga yang belum terdaftar sebagai penerima program ini.
        </div>
        <div class="form-group">
          <label class="form-label">Cari Warga</label>
          <input type="text" id="warga-search-bansos" class="form-control"
            placeholder="Ketik nama atau NIK warga..." autocomplete="off">
        </div>
        <div id="warga-results-bansos" style="max-height:320px;overflow-y:auto;border:1px solid var(--color-border);border-radius:var(--radius-md);display:none"></div>
        <div id="selected-warga-list" style="margin-top:12px;display:flex;flex-direction:column;gap:6px"></div>
        <div id="selected-warga-inputs"></div>
      </div>
      <div class="modal__footer">
        <button type="button" class="btn btn--ghost" onclick="document.getElementById('modal-tambah').style.display='none'">Batal</button>
        <button type="submit" class="btn btn--primary" id="btn-tambah-submit" disabled>Tambahkan Terpilih</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
// ── Select all / bulk ─────────────────────────────────────
(function() {
  const selectAll = document.getElementById('select-all');
  const checks    = document.querySelectorAll('.row-check');
  const countEl   = document.getElementById('selected-count');
  const countNum  = document.getElementById('count-num');
  const btnBulk   = document.getElementById('btn-bulk');
  const bulkInputs= document.getElementById('bulk-inputs');

  function updateBulk() {
    const checked = [...checks].filter(c => c.checked);
    const n = checked.length;
    countNum.textContent = n;
    countEl.style.display = n > 0 ? 'inline' : 'none';
    btnBulk.style.display = n > 0 ? 'inline-flex' : 'none';
    bulkInputs.innerHTML  = checked.map(c =>
      `<input type="hidden" name="warga_ids[]" value="${c.value}">`
    ).join('');
  }

  selectAll?.addEventListener('change', function() {
    checks.forEach(c => c.checked = this.checked);
    updateBulk();
  });
  checks.forEach(c => c.addEventListener('change', updateBulk));
})();

// ── Warga search dalam modal tambah penerima ──────────────
(function() {
  const input      = document.getElementById('warga-search-bansos');
  const resultsEl  = document.getElementById('warga-results-bansos');
  const selectedEl = document.getElementById('selected-warga-list');
  const inputsEl   = document.getElementById('selected-warga-inputs');
  const btnSubmit  = document.getElementById('btn-tambah-submit');
  const selected   = new Map(); // id → data

  let timer;
  input?.addEventListener('input', function() {
    clearTimeout(timer);
    const q = this.value.trim();
    if (q.length < 2) { resultsEl.style.display = 'none'; return; }
    timer = setTimeout(async () => {
      const res  = await fetch(`/api/bansos/{{ $banso->id }}/warga-eligible?q=${encodeURIComponent(q)}`);
      const data = await res.json();
      resultsEl.innerHTML = '';
      if (!data.length) {
        resultsEl.innerHTML = '<div style="padding:12px;font-size:13px;color:var(--color-text-secondary)">Tidak ada warga yang sesuai atau semua sudah terdaftar.</div>';
      } else {
        data.forEach(w => {
          const item = document.createElement('div');
          item.style.cssText = 'display:flex;justify-content:space-between;align-items:center;padding:10px 14px;cursor:pointer;border-bottom:1px solid var(--color-border);font-size:13px;transition:background 100ms';
          item.innerHTML = `
            <div>
              <strong>${w.text}</strong>
              <div style="font-size:11px;color:var(--color-text-secondary)">${w.rt} · NIK: ${w.nik}</div>
            </div>
            <button type="button" class="btn btn--primary btn--sm" style="flex-shrink:0">+ Pilih</button>
          `;
          item.addEventListener('mouseenter', () => item.style.background = 'var(--prim-blue-50)');
          item.addEventListener('mouseleave', () => item.style.background = '');
          item.querySelector('button').addEventListener('click', () => {
            if (selected.has(w.id)) return;
            selected.set(w.id, w);
            renderSelected();
            resultsEl.style.display = 'none';
            input.value = '';
          });
          resultsEl.appendChild(item);
        });
      }
      resultsEl.style.display = 'block';
    }, 300);
  });

  function renderSelected() {
    selectedEl.innerHTML = '';
    inputsEl.innerHTML   = '';
    selected.forEach((w, id) => {
      const tag = document.createElement('div');
      tag.style.cssText = 'display:flex;align-items:center;justify-content:space-between;padding:8px 12px;background:var(--prim-blue-50);border:1px solid var(--prim-blue-100);border-radius:var(--radius-md);font-size:13px';
      tag.innerHTML = `
        <span><strong>${w.text}</strong> <span style="color:var(--color-text-secondary);font-size:11px">${w.rt}</span></span>
        <button type="button" style="background:none;border:none;cursor:pointer;color:var(--color-danger);font-size:16px;padding:0 4px" data-id="${id}">✕</button>
      `;
      tag.querySelector('button').addEventListener('click', function() {
        selected.delete(Number(this.dataset.id));
        renderSelected();
      });
      selectedEl.appendChild(tag);

      const inp = document.createElement('input');
      inp.type  = 'hidden';
      inp.name  = 'warga_ids[]';
      inp.value = id;
      inputsEl.appendChild(inp);
    });
    btnSubmit.disabled = selected.size === 0;
    btnSubmit.textContent = selected.size > 0
      ? `Tambahkan ${selected.size} Warga`
      : 'Tambahkan Terpilih';
  }

  document.addEventListener('click', e => {
    if (!input?.contains(e.target) && !resultsEl?.contains(e.target)) {
      resultsEl.style.display = 'none';
    }
  });
})();
</script>
@endpush
@endsection
