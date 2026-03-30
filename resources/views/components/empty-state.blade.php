@props([
  'icon'  => '📭',
  'title' => 'Tidak ada data',
  'desc'  => 'Belum ada data yang ditampilkan.',
])

<div class="empty-state">
  <div class="empty-state__icon" aria-hidden="true">{{ $icon }}</div>
  <div class="empty-state__title">{{ $title }}</div>
  <p class="empty-state__desc">{{ $desc }}</p>
  @if($slot->isNotEmpty())
    <div style="margin-top: var(--space-5)">{{ $slot }}</div>
  @endif
</div>
