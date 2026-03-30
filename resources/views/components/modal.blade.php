@props([
  'id'    => 'modal',
  'title' => '',
  'size'  => 'md',
])

<div
  id="{{ $id }}"
  class="modal-backdrop"
  style="display:none"
  role="dialog"
  aria-modal="true"
  aria-labelledby="{{ $id }}-title"
  data-modal
>
  <div class="modal {{ $size === 'lg' ? 'modal--lg' : '' }}">
    <div class="modal__header">
      <h2 class="modal__title" id="{{ $id }}-title">{{ $title }}</h2>
      <button
        class="modal__close"
        type="button"
        aria-label="Tutup dialog"
        data-modal-close="{{ $id }}"
      >✕</button>
    </div>

    <div class="modal__body">
      {{ $slot }}
    </div>

    @if(isset($footer))
      <div class="modal__footer">{{ $footer }}</div>
    @endif
  </div>
</div>
