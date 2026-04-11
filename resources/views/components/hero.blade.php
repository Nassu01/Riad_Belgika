@php
    $locale = app()->getLocale();
    $siteName = $settings?->site_name ?? 'Riad Belgika';

    $tagline = is_array($settings?->site_tagline)
        ? ($settings->site_tagline[$locale] ?? $settings->site_tagline['fr'] ?? $settings->site_tagline['en'] ?? reset($settings->site_tagline))
        : ($settings?->site_tagline ?? null);

    $heroTitle = strtoupper($siteName);
    $heroText = $tagline ?: match ($locale) {
        'en' => 'Welcome to RIAD BELGIKA — where time slows, luxury whispers, and serenity envelopes you in the heart of the Atlas Mountains.',
        'ar' => 'مرحبا بكم في رياض بلجيكا، حيث يبطؤ الزمن وتهمس الفخامة وتغلفكم السكينة في قلب جبال الأطلس.',
        default => 'Bienvenue à RIAD BELGIKA — où le temps ralentit, le luxe murmure et la sérénité vous enveloppe au coeur des montagnes de l’Atlas.',
    };
    $discoverLabel = match ($locale) {
        'en' => 'DISCOVER THE RIAD',
        'ar' => 'اكتشف الرياض',
        default => 'DÉCOUVRIR LE RIAD',
    };
    $eyebrow = match ($locale) {
        'en' => 'OURIKA VALLEY · 20 MINUTES FROM MARRAKECH',
        'ar' => 'وادي أوريكا · 20 دقيقة من مراكش',
        default => 'VALLÉE DE L’OURIKA · 20 MINUTES DE MARRAKECH',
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

            <p class="rb-hero__text">
                {{ $heroText }}
            </p>

            <div class="rb-hero__actions">
                <a href="#about" class="rb-hero__button rb-hero__button--outline">
                    {{ $discoverLabel }}
                </a>
            </div>
        </div>
    </div>

    <div class="rb-hero__scroll" aria-hidden="true">
        <div class="rb-hero__scroll-line"></div>
        <div class="rb-hero__scroll-dot"></div>
    </div>
</section>
