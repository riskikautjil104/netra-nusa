@props([
    'infographic',
])

@php
    $media = $infographic->media;
    $showMedia = $media && $media->isImage() && $media->consent_status->allowsPublicDisplay();
@endphp

<figure class="card-hover border border-line bg-white p-5 rounded-[4px] space-y-4 group">
    @if ($showMedia)
        <div data-public-media-frame class="public-media-frame overflow-hidden rounded-[4px] border border-line">
            <img
                src="{{ route('media.show', $media) }}"
                alt="{{ $infographic->alt_text }}"
                loading="lazy"
                class="w-full object-contain max-h-[620px] transition-transform duration-300 ease-out group-hover:scale-[1.02]"
            >
        </div>
    @endif

    <figcaption class="space-y-2 border-t border-line pt-3 text-sm">
        <p class="font-semibold text-navy">{{ $infographic->title }}</p>
        <p class="text-xs text-muted">
            <strong>Sumber:</strong>
            @if ($infographic->source_url)
                <a href="{{ $infographic->source_url }}" target="_blank" rel="noopener noreferrer" class="text-teal hover:underline">
                    {{ $infographic->source_name }}
                </a>
            @else
                {{ $infographic->source_name }}
            @endif
            &middot;
            <strong>Periode data:</strong> {{ $infographic->data_period }}
            @if ($infographic->creator_credit)
                &middot; <strong>Pembuat:</strong> {{ $infographic->creator_credit }}
            @endif
        </p>
        @if ($infographic->methodology_note)
            <p class="text-xs leading-relaxed text-muted">
                <strong>Catatan metodologi:</strong> {{ $infographic->methodology_note }}
            </p>
        @endif
    </figcaption>
</figure>
