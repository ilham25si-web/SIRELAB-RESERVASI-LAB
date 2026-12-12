@props(['name', 'label', 'type' => 'text', 'value' => null])
<div class="mb-3">
    <label for="{{ $name }}" class="form-label">{{ $label }}</label>
    <input id="{{ $name }}" type="{{ $type }}" name="{{ $name }}"
           value="{{ $type === 'password' ? '' : old($name, $value) }}"
           class="form-control @error($name) is-invalid @enderror" {{ $attributes }}>
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>