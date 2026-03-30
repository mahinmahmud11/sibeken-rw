@props([
  'title' => '',
  'desc'  => null,
])

<div class="page__header">
  <div class="page__meta">
    <h1 class="page__title">{{ $title }}</h1>
    @if($desc)
      <p class="page__desc">{{ $desc }}</p>
    @endif
  </div>
  @if(isset($actions))
    <div class="page__actions">{{ $actions }}</div>
  @endif
</div>
