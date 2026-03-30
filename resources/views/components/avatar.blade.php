@props([
  'name' => '?',
  'size' => 'md',
  'color' => null,
])

@php
  $initials = collect(explode(' ', $name))
    ->take(2)
    ->map(fn($w) => strtoupper($w[0] ?? ''))
    ->join('');

  $colors = ['#1565C0','#00838F','#2E7D32','#E65100','#6A1B9A','#AD1457'];
  $bgColor = $color ?? $colors[crc32($name) % count($colors)];
@endphp

<div
  class="avatar avatar--{{ $size }}"
  style="background: {{ $bgColor }}"
  title="{{ $name }}"
  aria-label="{{ $name }}"
>{{ $initials }}</div>
