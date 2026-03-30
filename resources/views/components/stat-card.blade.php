@props([
  'label'     => '',
  'value'     => '0',
  'icon'      => null,
  'color'     => 'blue',
  'delta'     => null,
  'deltaType' => 'neutral',
  'href'      => null,
])

@php
  $tag = $href ? 'a' : 'div';
  $extra = $href ? "href=\"{$href}\" style=\"text-decoration:none\"" : '';
@endphp

<{{ $tag }} class="stat-card stat-card--{{ $color }}" {!! $extra !!}>
  @if($icon)
    <div class="stat-card__icon">{{ $icon }}</div>
  @endif
  <div class="stat-card__label">{{ $label }}</div>
  <div class="stat-card__value">{{ $value }}</div>
  @if($delta)
    <div class="stat-card__delta stat-card__delta--{{ $deltaType }}">
      @if($deltaType === 'up')   ↑ @endif
      @if($deltaType === 'down') ↓ @endif
      {{ $delta }}
    </div>
  @endif
</{{ $tag }}>
