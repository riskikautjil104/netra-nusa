@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'required' => false,
    'hint' => null,
])

@php
    $fieldId = $attributes->get('id', $name);
    $fieldValue = old($name, $value);
@endphp

<div class="space-y-1.5">
    <label for="{{ $fieldId }}" class="block text-sm font-semibold text-navy">
        {{ $label }}
        @if ($required)
            <span class="text-red-700" aria-hidden="true">*</span>
        @endif
    </label>

    @if ($type === 'textarea')
        <textarea
            id="{{ $fieldId }}"
            name="{{ $name }}"
            @if ($required) required @endif
            {{ $attributes->merge(['class' => 'block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-base text-ink placeholder:text-muted focus:border-teal focus:outline-none']) }}
        >{{ $fieldValue }}</textarea>
    @else
        <input
            id="{{ $fieldId }}"
            name="{{ $name }}"
            type="{{ $type }}"
            value="{{ $fieldValue }}"
            @if ($required) required @endif
            {{ $attributes->merge(['class' => 'block w-full rounded-[4px] border border-line bg-white px-3 py-2 text-base text-ink placeholder:text-muted focus:border-teal focus:outline-none']) }}
        >
    @endif

    @if ($hint)
        <p class="text-xs text-muted">{{ $hint }}</p>
    @endif

    @error($name)
        <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
    @enderror
</div>
