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

<div class="reservation-actions" aria-label="Reservation methods">
    <a
        href="{{ route('reservation.whatsapp') }}"
        class="reservation-action reservation-action--whatsapp js-reveal"
        aria-label="{{ $labels['whatsapp'] }}"
    >
        <span class="reservation-action__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 11.5A8.5 8.5 0 0 1 7.4 19l-3.4 1 1.1-3.2A8.5 8.5 0 1 1 20 11.5Z"></path>
            </svg>
        </span>
        <span class="reservation-action__label">{{ $labels['whatsapp'] }}</span>
    </a>

    <a
        href="{{ route('reservation.booking') }}"
        class="reservation-action reservation-action--booking js-reveal js-reveal--delay-1"
        aria-label="{{ $labels['booking'] }}"
    >
        <span class="reservation-action__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="4" y="5" width="16" height="15" rx="2"></rect>
                <path d="M8 3v4"></path>
                <path d="M16 3v4"></path>
                <path d="M4 10h16"></path>
            </svg>
        </span>
        <span class="reservation-action__label">{{ $labels['booking'] }}</span>
    </a>

    <a
        href="{{ route('reservation.airbnb') }}"
        class="reservation-action reservation-action--airbnb js-reveal js-reveal--delay-2"
        aria-label="{{ $labels['airbnb'] }}"
    >
        <span class="reservation-action__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 20c-2.5 0-5-1.7-5-4.6 0-1.9 1.1-3.7 2.6-6.1L12 5l2.4 4.3c1.5 2.4 2.6 4.2 2.6 6.1 0 2.9-2.5 4.6-5 4.6Z"></path>
                <circle cx="12" cy="15" r="2.3"></circle>
            </svg>
        </span>
        <span class="reservation-action__label">{{ $labels['airbnb'] }}</span>
    </a>
</div>