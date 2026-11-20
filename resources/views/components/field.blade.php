@props(['name', 'label', 'type' => 'text', 'value' => null, 'hint' => null])

<div>
    <label for="{{ $name }}" class="field-label">{{ $label }}</label>

    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
           @unless (in_array($type, ['password', 'file'])) value="{{ old($name, $value) }}" @endunless
           {{ $attributes->class(['field-input', 'border-red-500' => $errors->has($name)]) }}>

    @if ($hint)
        <p class="field-hint">{{ $hint }}</p>
    @endif

    @error($name)
        <p class="field-error">{{ $message }}</p>
    @enderror
</div>