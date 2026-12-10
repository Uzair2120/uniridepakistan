@props([
    'name',
    'label',
    'required' => false,
    'hint' => null,
    'id' => null,
])

@php
    $fieldId = $id ?? str_replace(['[', ']'], ['_', ''], $name);
@endphp

<div {{ $attributes->merge(['class' => 'space-y-1.5']) }}>
    <label for="{{ $fieldId }}" class="block text-sm font-medium text-slate-800">
        {{ $label }}
        @if ($required)
            <span class="text-red-600" aria-hidden="true">*</span>
        @endif
    </label>

    {{ $slot }}

    @if ($hint)
        <p class="text-xs text-slate-500">{{ $hint }}</p>
    @endif

    @error($name)
        <p class="text-xs font-medium text-red-600" role="alert">{{ $message }}</p>
    @enderror
</div>
