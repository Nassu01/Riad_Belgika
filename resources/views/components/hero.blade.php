@php
    $locale = app()->getLocale();
    $isEnglish = $locale === 'en';

    $siteName = $settings?->site_name ?? 'Riad Belgika';

    $tagline = is_array($settings?->site_tagline)
        ? ($settings->site_tagline[$locale] ?? $settings->site_tagline['fr'] ?? $settings->site_tagline['en'] ?? reset($settings->site_tagline))
        : ($settings?->site_tagline ?? null);

    $heroTitle = strtoupper($siteName);
    $heroSubtitle = $isEnglish
        ? 'Where Heritage Meets Tranquility'
        : 'Là où l’héritage rencontre la tranquillité';
    $heroText = $tagline ?: ($isEnglish
        ? 'An exclusive sanctuary near Marrakech shaped by calm, light, and refined Moroccan hospitality.'
        : 'Un sanctuaire exclusif près de Marrakech, façonné par le calme, la lumière et l’hospitalité marocaine raffinée.');
    $reserveLabel = $isEnglish ? 'Reserve Your Stay' : 'Réservez votre séjour';
    $exploreLabel = $isEnglish ? 'Discover the Rooms' : 'Découvrir les chambres';
    $eyebrow = $isEnglish ? 'Luxury Stay in Marrakech' : 'Séjour d’exception à Marrakech';
    $backgroundImage = !empty($settings?->hero_image)
        ? asset($settings->hero_image)
        : asset('template/img/banner/banner2.png');
@endphp

<section
    class="rb-hero"
    style="background-image: linear-gradient(rgba(8, 14, 24, 0.45), rgba(8, 14, 24, 0.45)), url('{{ $backgroundImage }}');"
>
    <div class="rb-hero__overlay"></div>

    <div class="rb-hero__content">
        <div class="rb-hero__center">
            <span class="rb-hero__eyebrow">{{ $eyebrow }}</span>

            <h1 class="rb-hero__title">{{ $heroTitle }}</h1>

            <div class="rb-hero__divider"></div>

            <h2 class="rb-hero__subtitle">{{ $heroSubtitle }}</h2>

            <p class="rb-hero__text">
                {{ $heroText }}
            </p>

            <div class="rb-hero__actions">
                <a href="{{ route('reservation.index') }}" class="rb-hero__button">
                    {{ $reserveLabel }}
                </a>

                <a href="{{ route('rooms.index') }}" class="rb-hero__button rb-hero__button--ghost">
                    {{ $exploreLabel }}
                </a>
            </div>
        </div>

        <div class="rb-hero__scroll">
            <span class="rb-hero__scroll-mouse"></span>
        </div>
    </div>
</section>
