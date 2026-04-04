@props([
    'experience',
    'icon' => 'sparkles',
])

@php
    $locale = app()->getLocale();

    $title = trim(
        data_get($experience->title, $locale)
        ?? data_get($experience->title, 'en')
        ?? ''
    );

    $description = trim(
        data_get($experience->short_description, $locale)
        ?? data_get($experience->short_description, 'en')
        ?? data_get($experience->description, $locale)
        ?? data_get($experience->description, 'en')
        ?? ''
    );

    if ($title === '') {
        $title = 'Experience';
    }

    if ($description === '') {
        $description = 'Discover a curated moment at Riad Belgika.';
    }
@endphp

<article {{ $attributes->class(['experience-card', 'js-reveal']) }}>
    <div class="experience-card__icon-box" aria-hidden="true">
        @switch($icon)
            @case('mountain')
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 18h16L14 7l-3 5-2-3-5 9Z"></path>
                </svg>
                @break

            @case('cup')
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M7 9h8v4a4 4 0 0 1-4 4 4 4 0 0 1-4-4V9Z"></path>
                    <path d="M15 10h2a2 2 0 1 1 0 4h-2"></path>
                    <path d="M8 20h6"></path>
                    <path d="M8 5h.01"></path>
                    <path d="M11 5h.01"></path>
                    <path d="M14 5h.01"></path>
                </svg>
                @break

            @case('users')
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 19a4 4 0 0 0-8 0"></path>
                    <circle cx="12" cy="10" r="3"></circle>
                    <path d="M20 19a3.5 3.5 0 0 0-3-3.46"></path>
                    <path d="M17 7.2a3 3 0 0 1 0 5.6"></path>
                </svg>
                @break

            @case('sparkles')
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m12 3 1.3 4.2L17.5 8l-4.2 1.3L12 13.5 10.7 9.3 6.5 8l4.2-.8L12 3Z"></path>
                    <path d="m18 14 .8 2.5L21.5 17l-2.7.5L18 20l-.8-2.5-2.7-.5 2.7-.5L18 14Z"></path>
                    <path d="m6 14 .7 2.1L9 16.5l-2.3.4L6 19l-.7-2.1L3 16.5l2.3-.4L6 14Z"></path>
                </svg>
                @break

            @default
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m12 3 1.3 4.2L17.5 8l-4.2 1.3L12 13.5 10.7 9.3 6.5 8l4.2-.8L12 3Z"></path>
                    <path d="m18 14 .8 2.5L21.5 17l-2.7.5L18 20l-.8-2.5-2.7-.5 2.7-.5L18 14Z"></path>
                    <path d="m6 14 .7 2.1L9 16.5l-2.3.4L6 19l-.7-2.1L3 16.5l2.3-.4L6 14Z"></path>
                </svg>
        @endswitch
    </div>

    <h3 class="experience-card__title">
        {{ $title }}
    </h3>

    <p class="experience-card__text">
        {{ $description }}
    </p>
</article>