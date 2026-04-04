@php
    $locale = app()->getLocale();
    $variant = $variant ?? 'riad';
    $isHostVariant = $variant === 'host';

    $t = function ($value) use ($locale) {
        if (is_array($value)) {
            return $value[$locale] ?? $value['fr'] ?? $value['en'] ?? reset($value);
        }

        return $value;
    };

    $eyebrow = trim((string) ($t($page->subtitle) ?? ''));
    $title = trim((string) ($t($page->title) ?? ''));
    $content = trim((string) ($t($page->content) ?? ''));
    $buttonText = trim((string) ($t($page->hero_button_text) ?? ''));
    $buttonLink = $page->hero_button_link ?? null;

    $sectionImage = $image ?? null;
    $defaultImage = $isHostVariant
        ? asset('template/img/about/2.png')
        : asset('template/img/about/about_1.png');
    $galleryImages = is_array($page->gallery_images ?? null) ? $page->gallery_images : [];
    $storyImage = $sectionImage
        ?: (!empty($galleryImages[0]) ? asset($galleryImages[0]) : (!empty($page->hero_image) ? asset($page->hero_image) : $defaultImage));

    $fallbackEyebrow = $isHostVariant
        ? ($locale === 'en' ? 'The Host Spirit' : 'L’esprit de l’hôte')
        : ($locale === 'en' ? 'Inspired by Berber traditions' : 'Inspiré par les traditions berbères');

    $fallbackTitle = $isHostVariant
        ? ($locale === 'en' ? 'The Host Story' : 'L’histoire de l’hôte')
        : ($locale === 'en' ? 'The Story of the Riad' : 'L’histoire du riad');

    $resolvedEyebrow = $eyebrow !== '' ? $eyebrow : $fallbackEyebrow;
    $resolvedTitle = $title !== '' ? $title : $fallbackTitle;
@endphp

<section class="rb-story-block {{ $isHostVariant ? 'rb-story-block--host' : 'rb-story-block--riad' }}">
    <div class="rb-story-block__shell">
        <div class="rb-story-block__media rb-reveal">
            <div class="rb-story-block__frame">
                <img src="{{ $storyImage }}" alt="{{ $resolvedTitle }}" class="rb-story-block__image">
            </div>
        </div>

        <div class="rb-story-block__content rb-reveal rb-reveal--delay">
            <span class="rb-story-block__eyebrow">{{ $resolvedEyebrow }}</span>
            <h2 class="rb-story-block__title">{{ $resolvedTitle }}</h2>
            <div class="rb-story-block__divider"></div>

            @if($content !== '')
                <div class="rb-story-block__text">
                    @foreach(preg_split("/(\r\n|\n|\r){2,}/", $content) as $paragraph)
                        @if(trim($paragraph) !== '')
                            <p>{!! nl2br(e(trim($paragraph))) !!}</p>
                        @endif
                    @endforeach
                </div>
            @endif

            @if($buttonText !== '' && !empty($buttonLink))
                <a href="{{ url($buttonLink) }}" class="rb-story-block__link">
                    {{ $buttonText }}
                </a>
            @endif
        </div>
    </div>
</section>
