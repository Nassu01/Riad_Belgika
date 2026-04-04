@php
    $locale = app()->getLocale();

    $t = function ($value) use ($locale) {
        if (is_array($value)) {
            return $value[$locale] ?? $value['fr'] ?? reset($value);
        }

        return $value;
    };
@endphp

<article class="card">
    <img
        src="{{ $room->featured_image ?: 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=1200&q=80' }}"
        alt="{{ $t($room->title) }}"
        class="detail-image"
    >

    <div class="card-body">
        <h3 class="card-title">{{ $t($room->title) }}</h3>
        <p class="muted">{{ $t($room->short_description) }}</p>

        <ul class="meta-list">
            @if($room->capacity)
                <li>Capacité : {{ $room->capacity }}</li>
            @endif

            @if($room->size)
                <li>{{ $room->size }}</li>
            @endif

            @if($room->price_note)
                <li>{{ $room->price_note }}</li>
            @endif
        </ul>

        <div style="margin-top: 18px;">
            <a href="{{ route('rooms.show', $room->slug) }}" class="btn">
                Voir le détail
            </a>
        </div>
    </div>
</article>