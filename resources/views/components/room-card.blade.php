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
    $fallbackImages = [
        asset('template/img/offers/1.png'),
        asset('template/img/offers/2.png'),
        asset('template/img/offers/3.png'),
    ];
    $fallbackIndex = $room->id ? (($room->id - 1) % count($fallbackImages)) : 0;
    $image = !empty($room->featured_image)
        ? asset($room->featured_image)
        : $fallbackImages[$fallbackIndex];

    $capacityLabel = $room->capacity
        ? match ($locale) {
            'en' => $room->capacity . ' Guests',
            'ar' => $room->capacity . ' ????',
            default => $room->capacity . ' Voyageurs',
        }
        : null;

    $sizeLabel = !empty($room->size) ? trim((string) $room->size) : null;
    $priceLabel = !empty($room->price_note) ? trim((string) $room->price_note) : null;
    $bookLabel = match ($locale) {
        'en' => 'View Room',
        'ar' => '??? ??????',
        default => 'Voir la chambre',
    };
    $summary = $description !== '' ? \Illuminate\Support\Str::limit($description, 140) : '';
@endphp

<div class="col-xl-4 col-md-6 col-lg-4">
    <article class="rb-room-card rb-reveal">
        <a href="{{ route('rooms.show', $room->slug) }}" class="rb-room-card__media-link" aria-label="{{ $bookLabel }}: {{ $title }}">
            <div class="rb-room-card__media">
                <img src="{{ $image }}" alt="{{ $title }}" class="rb-room-card__image">
                <div class="rb-room-card__shade"></div>
                <span class="rb-room-card__floating-link">{{ $bookLabel }}</span>
            </div>
        </a>

        <div class="rb-room-card__body">
            @if($capacityLabel || $sizeLabel || $priceLabel)
                <div class="rb-room-card__meta">
                    @if($capacityLabel)
                        <span class="rb-room-card__meta-item">{{ $capacityLabel }}</span>
                    @endif

                    @if($sizeLabel)
                        <span class="rb-room-card__meta-item">{{ $sizeLabel }}</span>
                    @endif

                    @if($priceLabel)
                        <span class="rb-room-card__meta-item">{{ $priceLabel }}</span>
                    @endif
                </div>
            @endif

            <h3 class="rb-room-card__title">
                <a href="{{ route('rooms.show', $room->slug) }}">{{ $title }}</a>
            </h3>

            @if($summary !== '')
                <p class="rb-room-card__description">{{ $summary }}</p>
            @endif

            <a href="{{ route('rooms.show', $room->slug) }}" class="rb-room-card__link">
                {{ $bookLabel }}
            </a>
        </div>
    </article>
</div>
