@php
    $locale = app()->getLocale();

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

    $sectionImage = $image
        ?? $page->hero_image
        ?? asset('images/about-story-placeholder.jpg');
@endphp

<section class="about-story-section">
    <div class="about-story-section__container">
        <div class="about-story-section__media js-reveal">
            <img
                src="{{ $sectionImage }}"
                alt="{{ $title !== '' ? $title : 'About story' }}"
                loading="lazy"
            >
        </div>

        <div class="about-story-section__content js-reveal js-reveal--delay-1">
            <x-section-title
                :eyebrow="$eyebrow"
                :title="$title"
                align="left"
            />

            @if($content !== '')
                <div class="about-story-section__text">
                    {!! nl2br(e($content)) !!}
                </div>
            @endif

            @if($buttonText !== '' && !empty($buttonLink))
                <a href="{{ url($buttonLink) }}" class="story-link-btn">
                    {{ $buttonText }}
                </a>
            @endif
        </div>
    </div>
</section>