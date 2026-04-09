@props([
    'experience',
    'layout' => 'grid',
])

@php
    $locale = app()->getLocale();

    $translate = function ($value) use ($locale) {
        if (is_array($value)) {
            return $value[$locale] ?? $value['fr'] ?? $value['en'] ?? reset($value);
        }

        return $value;
    };

    $title = trim((string) ($translate($experience->title) ?? 'Experience'));
    $description = trim((string) (
        $translate($experience->short_description)
        ?? $translate($experience->description)
        ?? ''
    ));

    $summary = $description !== '' ? \Illuminate\Support\Str::limit($description, 150) : '';
    $iconVariant = $experience->id ? (($experience->id - 1) % 4) : 0;
    $reserveLabel = match ($locale) {
        'en' => 'Reserve Experience',
        'ar' => '???? ???????',
        default => 'Réserver l’expérience',
    };
@endphp

<div class="{{ $layout === 'carousel' ? 'rb-exp-section__slide' : 'rb-exp-section__item' }}">
    <article class="rb-exp-card rb-reveal">
        <div class="rb-exp-card__icon-box" aria-hidden="true">
            @if($iconVariant === 0)
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 3l7 4v10l-7 4-7-4V7l7-4z"></path>
                    <path d="M9 12l2 2 4-4"></path>
                </svg>
            @elseif($iconVariant === 1)
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 21s-6-4.35-6-10a6 6 0 1112 0c0 5.65-6 10-6 10z"></path>
                    <circle cx="12" cy="11" r="2.5"></circle>
                </svg>
            @elseif($iconVariant === 2)
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 18h16"></path>
                    <path d="M6 18V8l6-4 6 4v10"></path>
                    <path d="M9.5 12h5"></path>
                </svg>
            @else
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 20c4-2.2 6-5.1 6-8.5V6l-6-2-6 2v5.5C6 14.9 8 17.8 12 20z"></path>
                    <path d="M12 8v4"></path>
                    <path d="M10 12h4"></path>
                </svg>
            @endif
        </div>

        <div class="rb-exp-card__body">
            <h3 class="rb-exp-card__title">{{ $title }}</h3>

            @if($summary !== '')
                <p class="rb-exp-card__text">{{ $summary }}</p>
            @endif

            <a href="{{ route('reservation.index') }}" class="rb-exp-card__link">
                {{ $reserveLabel }}
            </a>
        </div>
    </article>
</div>
