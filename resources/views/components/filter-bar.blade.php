@props([
  'placeholder' => 'Cari...',
  'value'       => '',
  'action'      => null,
  'method'      => 'GET',
])

<form
  method="{{ strtoupper($method) === 'GET' ? 'GET' : 'POST' }}"
  @if($action) action="{{ $action }}" @endif
  class="filter-bar"
  role="search"
>
  @if(strtoupper($method) !== 'GET') @csrf @endif

  <div class="filter-bar__search">
    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
      <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
    </svg>
    <input
      type="search"
      name="q"
      value="{{ $value }}"
      placeholder="{{ $placeholder }}"
      aria-label="{{ $placeholder }}"
    >
  </div>

  @if(isset($filters))
    <div class="filter-bar__selects">{{ $filters }}</div>
  @endif

  <div class="filter-bar__spacer"></div>

  @if(isset($actions))
    <div style="display:flex;gap:var(--space-2)">{{ $actions }}</div>
  @endif
</form>
