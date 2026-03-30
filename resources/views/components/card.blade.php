@props([
  'title'    => null,
  'subtitle' => null,
  'raised'   => false,
])

<div class="card {{ $raised ? 'card--raised' : '' }}" {{ $attributes }}>

  @if($title || isset($actions))
    <div class="card__header">
      <div>
        @if($title)
          <div class="card__title">{{ $title }}</div>
        @endif
        @if($subtitle)
          <div class="card__subtitle">{{ $subtitle }}</div>
        @endif
      </div>
      @if(isset($actions))
        <div class="card__actions">{{ $actions }}</div>
      @endif
    </div>
  @endif

  @if(isset($flush))
    <div class="card__body--flush">{{ $flush }}</div>
  @else
    <div class="card__body">{{ $slot }}</div>
  @endif

  @if(isset($footer))
    <div class="card__footer">{{ $footer }}</div>
  @endif

</div>
