@php
    $locale = app()->getLocale();
    $siteName = $settings?->site_name ?? 'Riad Belgika';

    $tagline = is_array($settings?->site_tagline)
        ? ($settings->site_tagline[$locale] ?? $settings->site_tagline['fr'] ?? $settings->site_tagline['en'] ?? reset($settings->site_tagline))
        : ($settings?->site_tagline ?? null);

    $heroTitle = strtoupper($siteName);
    $heroSubtitle = match ($locale) {
        'en' => 'Where Heritage Meets Tranquility',
        'ar' => 'حيث يلتقي التراث بالسكينة',
        default => 'Là où l’héritage rencontre la tranquillité',
    };
    $heroText = $tagline ?: match ($locale) {
        'en' => 'An exclusive sanctuary near Marrakech shaped by calm, light, and refined Moroccan hospitality.',
        'ar' => 'ملاذ حصري قرب مراكش، تصوغه السكينة والضوء وكرم الضيافة المغربية الراقية.',
        default => 'Un sanctuaire exclusif près de Marrakech, façonné par le calme, la lumière et l’hospitalité marocaine raffinée.',
    };
    $reserveLabel = match ($locale) {
        'en' => 'Reserve Your Stay',
        'ar' => 'احجز إقامتك',
        default => 'Réservez votre séjour',
    };
    $exploreLabel = match ($locale) {
        'en' => 'Discover the Rooms',
        'ar' => 'اكتشف الغرف',
        default => 'Découvrir les chambres',
    };
    $eyebrow = match ($locale) {
        'en' => 'Luxury Stay in Marrakech',
        'ar' => 'إقامة فاخرة في مراكش',
        default => 'Séjour d’exception à Marrakech',
    };
    $backgroundImage = !empty($settings?->hero_image)
        ? asset($settings->hero_image)
        : asset('template/img/banner/banner2.png');
@endphp

<section
    id="home"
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

    </div>
</section>
