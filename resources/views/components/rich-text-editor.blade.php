@props([
    'name',
    'label',
    'value' => null,
    'required' => false,
    'hint' => null,
])

@php
    $fieldId = $attributes->get('id', $name);
    $initialHtml = app(\App\Support\HtmlSanitizer::class)->sanitize((string) old($name, $value));
@endphp

<div class="space-y-1.5" data-rte-root>
    <label for="{{ $fieldId }}" class="block text-sm font-semibold text-navy">
        {{ $label }}
        @if ($required)
            <span class="text-red-700" aria-hidden="true">*</span>
        @endif
    </label>

    <div class="rounded-[4px] border border-line bg-white focus-within:border-teal">
        <div
            data-rte-toolbar
            role="toolbar"
            aria-label="Alat pemformatan teks"
            class="flex flex-wrap items-center gap-1 border-b border-line bg-paper px-2 py-1.5"
        >
            <button type="button" data-rte-action="bold" aria-label="Tebal" class="rounded-[4px] px-2.5 py-1 text-xs font-bold text-navy hover:bg-white border border-transparent hover:border-line">B</button>
            <button type="button" data-rte-action="italic" aria-label="Miring" class="rounded-[4px] px-2.5 py-1 text-xs italic font-semibold text-navy hover:bg-white border border-transparent hover:border-line">I</button>
            <button type="button" data-rte-action="strike" aria-label="Coret" class="rounded-[4px] px-2.5 py-1 text-xs line-through font-semibold text-navy hover:bg-white border border-transparent hover:border-line">S</button>
            <span class="mx-1 h-4 w-px bg-line" aria-hidden="true"></span>
            <button type="button" data-rte-action="h2" aria-label="Judul bagian" class="rounded-[4px] px-2.5 py-1 text-xs font-semibold text-navy hover:bg-white border border-transparent hover:border-line">H2</button>
            <button type="button" data-rte-action="h3" aria-label="Subjudul" class="rounded-[4px] px-2.5 py-1 text-xs font-semibold text-navy hover:bg-white border border-transparent hover:border-line">H3</button>
            <button type="button" data-rte-action="paragraph" aria-label="Paragraf" class="rounded-[4px] px-2.5 py-1 text-xs font-semibold text-navy hover:bg-white border border-transparent hover:border-line">P</button>
            <span class="mx-1 h-4 w-px bg-line" aria-hidden="true"></span>
            <button type="button" data-rte-action="bulletList" aria-label="Daftar berpoin" class="rounded-[4px] px-2.5 py-1 text-xs font-semibold text-navy hover:bg-white border border-transparent hover:border-line">&bull; Daftar</button>
            <button type="button" data-rte-action="orderedList" aria-label="Daftar bernomor" class="rounded-[4px] px-2.5 py-1 text-xs font-semibold text-navy hover:bg-white border border-transparent hover:border-line">1. Daftar</button>
            <button type="button" data-rte-action="blockquote" aria-label="Kutipan" class="rounded-[4px] px-2.5 py-1 text-xs font-semibold text-navy hover:bg-white border border-transparent hover:border-line">&ldquo;Kutipan&rdquo;</button>
            <button type="button" data-rte-action="hr" aria-label="Garis pemisah" class="rounded-[4px] px-2.5 py-1 text-xs font-semibold text-navy hover:bg-white border border-transparent hover:border-line">&mdash;</button>
            <span class="mx-1 h-4 w-px bg-line" aria-hidden="true"></span>
            <button type="button" data-rte-action="link" aria-label="Sisipkan tautan" class="rounded-[4px] px-2.5 py-1 text-xs font-semibold text-navy hover:bg-white border border-transparent hover:border-line">Tautan</button>
            <button type="button" data-rte-action="unlink" aria-label="Hapus tautan" class="rounded-[4px] px-2.5 py-1 text-xs font-semibold text-navy hover:bg-white border border-transparent hover:border-line">Lepas</button>
            <span class="mx-1 h-4 w-px bg-line" aria-hidden="true"></span>
            <button type="button" data-rte-action="undo" aria-label="Urungkan" class="rounded-[4px] px-2.5 py-1 text-xs font-semibold text-navy hover:bg-white border border-transparent hover:border-line">Undo</button>
            <button type="button" data-rte-action="redo" aria-label="Ulangi" class="rounded-[4px] px-2.5 py-1 text-xs font-semibold text-navy hover:bg-white border border-transparent hover:border-line">Redo</button>
        </div>

        <div data-rte-mount></div>

        <textarea
            id="{{ $fieldId }}"
            name="{{ $name }}"
            data-rte-input
            class="sr-only"
            tabindex="-1"
            aria-hidden="true"
            @if ($required) required @endif
        >{{ $initialHtml }}</textarea>
    </div>

    @if ($hint)
        <p class="text-xs text-muted">{{ $hint }}</p>
    @endif

    @error($name)
        <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
    @enderror
</div>
