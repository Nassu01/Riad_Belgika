@php
    $locale = app()->getLocale();

    $eyebrow = data_get($page->subtitle, $locale)
        ?? data_get($page->subtitle, 'fr')
        ?? data_get($page->subtitle, 'en')
        ?? '';

    $title = data_get($page->title, $locale)
        ?? data_get($page->title, 'fr')
        ?? data_get($page->title, 'en')
        ?? '';

    $rawContent = data_get($page->content, $locale)
        ?? data_get($page->content, 'fr')
        ?? data_get($page->content, 'en')
        ?? '';

    $paragraphs = collect(preg_split('/\r\n|\r|\n/', (string) $rawContent))
        ->map(fn ($paragraph) => trim((string) $paragraph))
        ->filter()
        ->values();

    if ($paragraphs->isEmpty() && filled($rawContent)) {
        $paragraphs = collect([(string) $rawContent]);
    }

    $sectionImage = $image ?: asset('img/atlas.jpg');
    $isHostVariant = ($variant ?? 'riad') === 'host';
@endphp

<section class="rb-about-split {{ $isHostVariant ? 'rb-about-split--host' : 'rb-about-split--riad' }}">
    <div class="rb-about-split__container">
        <div class="rb-about-split__media rb-reveal">
            <img src="{{ $sectionImage }}" alt="{{ $title }}" class="rb-about-split__image">
        </div>

        <div class="rb-about-split__content rb-reveal rb-reveal--delay">
            @if (filled($eyebrow))
                <span class="rb-about-split__eyebrow">{{ $eyebrow }}</span>
            @endif

            <h2 class="rb-about-split__title">{{ $title }}</h2>
            <div class="rb-about-split__divider"></div>

            @if ($paragraphs->isNotEmpty())
                <div class="rb-about-split__text">
                    @foreach ($paragraphs as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>
