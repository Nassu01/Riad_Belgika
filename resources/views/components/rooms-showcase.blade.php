@props([
    'rooms' => collect(),
    'heading' => null,
    'eyebrow' => null,
    'empty' => null,
])

@php
    $locale = app()->getLocale();

    $translate = function ($value) use ($locale) {
        if (is_array($value)) {
            return $value[$locale] ?? $value['fr'] ?? $value['en'] ?? reset($value);
        }

        return $value;
    };

    $fallbackImages = [
        asset('template/img/offers/1.png'),
        asset('template/img/offers/2.png'),
        asset('template/img/offers/3.png'),
    ];

    $displayRooms = collect($rooms)->take(3)->values();
@endphp

<section class="rb-rooms-gallery">
    <div class="rb-rooms-gallery__container">
        @if($heading || $eyebrow)
            <div class="rb-rooms-gallery__heading rb-reveal">
                @if($eyebrow)
                    <span class="rb-ui-badge">{{ $eyebrow }}</span>
                @endif

                @if($heading)
                    <h2 class="rb-rooms-gallery__title">{{ $heading }}</h2>
                @endif

                <div class="rb-rooms-gallery__divider"></div>
            </div>
        @endif

        @if($displayRooms->isEmpty())
            <p class="rb-rooms-gallery__empty">{{ $empty }}</p>
        @else
            <div class="rb-rooms-gallery__grid">
                @foreach($displayRooms as $room)
                    @php
                        $index = $loop->index;
                        $image = !empty($room->featured_image)
                            ? asset($room->featured_image)
                            : ($fallbackImages[$index] ?? $fallbackImages[0]);
                        $title = trim((string) ($translate($room->title) ?? 'Room'));
                    @endphp

                    <article class="rb-room-gallery-card">
                        <a href="{{ route('rooms.show', $room->slug) }}" class="rb-room-gallery-card__link" aria-label="{{ $title }}">
                            <div class="rb-room-gallery-card__media">
                                <img src="{{ $image }}" alt="{{ $title }}" class="rb-room-gallery-card__image">

                                <div class="rb-room-gallery-card__overlay rb-room-gallery-card__overlay--panel">
                                    <span class="rb-ui-badge rb-ui-badge--outline">{{ __('Stay') }}</span>
                                    <span class="rb-room-gallery-card__title">{{ $title }}</span>
                                </div>
                            </div>
                        </a>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>
