@props(['experience'])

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

    $image = !empty($experience->featured_image)
        ? asset($experience->featured_image)
        : asset('template/img/offers/2.png');

    $buttonLabel = $locale === 'en' ? 'Book now' : 'Réserver';
@endphp

<div class="col-xl-4 col-md-6 col-lg-4">
    <div class="single_offers">
        <div class="about_thumb">
            <img src="{{ $image }}" alt="{{ $title }}">
        </div>

        <h3>{{ $title }}</h3>

        <ul>
            @if($description !== '')
                <li>{{ $description }}</li>
            @endif
        </ul>

        <a href="{{ route('reservation.index') }}" class="book_now">
            {{ $buttonLabel }}
        </a>
    </div>
</div>
