@props([
    'settings' => null,
    'sectionId' => 'contact',
])

@php
    $locale = app()->getLocale();

    $labels = match ($locale) {
        'en' => [
            'heading' => 'Contact Us',
            'intro' => 'We look forward to welcoming you',
            'location' => 'Location',
            'phone' => 'Phone',
            'email' => 'Email',
            'location_main' => $settings?->contact_address ?: 'Ourika Valley, Marrakech Region',
            'location_sub' => '20 minutes from Marrakech city center',
        ],
        'ar' => [
            'heading' => '???? ???',
            'intro' => '????? ??? ??????? ???',
            'location' => '??????',
            'phone' => '??????',
            'email' => '?????? ??????????',
            'location_main' => $settings?->contact_address ?: '???? ??????? ??? ?????',
            'location_sub' => '??? ??? 20 ????? ?? ??? ????? ?????',
        ],
        default => [
            'heading' => 'Contactez-nous',
            'intro' => 'Nous avons hâte de vous accueillir',
            'location' => 'Localisation',
            'phone' => 'Téléphone',
            'email' => 'Email',
            'location_main' => $settings?->contact_address ?: 'Vallée de l’Ourika, région de Marrakech',
            'location_sub' => 'À 20 minutes du centre-ville de Marrakech',
        ],
    };

    $phone = $settings?->contact_phone ?: '+212 675 932 779';
    $email = $settings?->contact_email ?: 'contact@riadbelgika.com';
    $mapEmbed = 'https://www.google.com/maps?q=Ourika%20Valley%2C%20Marrakech&z=11&output=embed';
@endphp

<section id="{{ $sectionId }}" class="rb-contact-section">
    <div class="rb-contact-section__container">
        <div class="rb-contact-section__header rb-reveal">
            <h2 class="rb-contact-section__title">{{ $labels['heading'] }}</h2>
            <div class="rb-contact-section__line"></div>
            <p class="rb-contact-section__intro">{{ $labels['intro'] }}</p>
        </div>

        <div class="rb-contact-section__grid">
            <div class="rb-contact-card rb-reveal">
                <div class="rb-contact-card__icon-box" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 21s-6-5.2-6-11a6 6 0 1 1 12 0c0 5.8-6 11-6 11Z"/>
                        <circle cx="12" cy="10" r="2.5"/>
                    </svg>
                </div>
                <h3>{{ strtoupper($labels['location']) }}</h3>
                <p class="rb-contact-card__main-text">{{ $labels['location_main'] }}</p>
                <p class="rb-contact-card__sub-text">{{ $labels['location_sub'] }}</p>
            </div>

            <div class="rb-contact-card rb-reveal">
                <div class="rb-contact-card__icon-box" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.4 19.4 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.3 1.8.6 2.6a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6.2 6.2l1.4-1.2a2 2 0 0 1 2.1-.5c.8.3 1.7.5 2.6.6A2 2 0 0 1 22 16.9z"/>
                    </svg>
                </div>
                <h3>{{ strtoupper($labels['phone']) }}</h3>
                <p class="rb-contact-card__main-text">
                    <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}">{{ $phone }}</a>
                </p>
            </div>

            <div class="rb-contact-card rb-reveal">
                <div class="rb-contact-card__icon-box" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="5" width="18" height="14" rx="2"/>
                        <path d="M3 7l9 6 9-6"/>
                    </svg>
                </div>
                <h3>{{ strtoupper($labels['email']) }}</h3>
                <p class="rb-contact-card__main-text">
                    <a href="mailto:{{ $email }}">{{ $email }}</a>
                </p>
            </div>
        </div>

        <div class="rb-contact-section__map-wrap rb-reveal">
            <iframe
                src="{{ $mapEmbed }}"
                width="100%"
                height="450"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
            ></iframe>
        </div>
    </div>
</section>
