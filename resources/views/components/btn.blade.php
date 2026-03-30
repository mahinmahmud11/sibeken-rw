@props([
  'variant' => 'secondary',
  'size'    => 'md',
  'href'    => null,
  'type'    => 'button',
])

@if($href)
  <a
    href="{{ $href }}"
    class="btn btn--{{ $variant }} {{ $size !== 'md' ? 'btn--'.$size : '' }}"
    {{ $attributes }}
  >{{ $slot }}</a>
@else
  <button
    type="{{ $type }}"
    class="btn btn--{{ $variant }} {{ $size !== 'md' ? 'btn--'.$size : '' }}"
    {{ $attributes }}
  >{{ $slot }}</button>
@endif
