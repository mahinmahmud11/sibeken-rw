@props([
  'label'    => '',
  'name'     => '',
  'required' => false,
  'hint'     => null,
])

<div class="form-group">
  @if($label)
    <label
      @if($name) for="{{ $name }}" @endif
      class="form-label {{ $required ? 'form-label--required' : '' }}"
    >
      {{ $label }}
    </label>
  @endif

  {{ $slot }}

  @error($name)
    <div class="form-error" role="alert">{{ $message }}</div>
  @enderror

  @if($hint && !$errors->has($name))
    <div class="form-hint">{{ $hint }}</div>
  @endif
</div>
