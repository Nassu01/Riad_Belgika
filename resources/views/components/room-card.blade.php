@props(['room'])

@php
    $locale = app()->getLocale();

    $t = function ($value) use ($locale) {
        if (is_array($value)) {
            return $value[$locale] ?? $value['fr'] ?? $value['en'] ?? reset($value);
        }

        return $value;
    };

    $title = trim((string) ($t($room->title) ?? 'Room'));
    $description = trim((string) ($t($room->short_description) ?? ''));
    $image = !empty($room->featured_image)
        ? asset($room->featured_image)
        : asset('template/img/offers/1.png');

    $capacityLabel = $room->capacity
        ? ($locale === 'en' ? $room->capacity . ' Guests' : $room->capacity . ' Voyageurs')
        : null;

    $bookLabel = $locale === 'en' ? 'View Room' : 'Voir la chambre';
@endphp

<div class="col-xl-4 col-md-6 col-lg-4">
    <div class="single_offers">
        <div class="about_thumb">
            <img src="{{ $image }}" alt="{{ $title }}">
        </div>

        <h3>{{ $title }}</h3>

        <ul>
            @if($description)
                <li>{{ $description }}</li>
            @endif

            @if($capacityLabel)
                <li>{{ $capacityLabel }}</li>
            @endif

            @if(!empty($room->size))
                <li>{{ $room->size }}</li>
            @endif

            @if(!empty($room->price_note))
                <li>{{ $room->price_note }}</li>
            @endif
        </ul>

        <a href="{{ route('rooms.show', $room->slug) }}" class="book_now">
            {{ $bookLabel }}
        </a>
    </div>
</div>