@props([
  'type' => 'neutral',
  'dot'  => false,
])

<span
  class="badge badge--{{ $type }} {{ $dot ? 'badge--dot' : '' }}"
  {{ $attributes }}
>
  {{ $slot }}
</span>
