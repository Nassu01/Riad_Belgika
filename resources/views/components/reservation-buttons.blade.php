@php
    $isEnglish = app()->getLocale() === 'en';

    $labels = $isEnglish
        ? [
            'whatsapp' => 'Book via WhatsApp',
            'booking' => 'Book on Booking.com',
            'airbnb' => 'Book on Airbnb',
        ]
        : [
            'whatsapp' => 'Réserver via WhatsApp',
            'booking' => 'Réserver sur Booking.com',
            'airbnb' => 'Réserver sur Airbnb',
        ];
@endphp

<div class="row justify-content-center">
    <div class="col-md-4 mb-3">
        <a
            href="{{ route('reservation.whatsapp') }}"
            class="boxed-btn3 w-100 text-center d-block"
            aria-label="{{ $labels['whatsapp'] }}"
        >
            {{ $labels['whatsapp'] }}
        </a>
    </div>

    <div class="col-md-4 mb-3">
        <a
            href="{{ route('reservation.booking') }}"
            class="boxed-btn3 w-100 text-center d-block"
            aria-label="{{ $labels['booking'] }}"
        >
            {{ $labels['booking'] }}
        </a>
    </div>

    <div class="col-md-4 mb-3">
        <a
            href="{{ route('reservation.airbnb') }}"
            class="boxed-btn3 w-100 text-center d-block"
            aria-label="{{ $labels['airbnb'] }}"
        >
            {{ $labels['airbnb'] }}
        </a>
    </div>
</div>