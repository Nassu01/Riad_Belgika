@props([
    'image' => null,
])

@php
    $locale = app()->getLocale();
    $isEnglish = $locale === 'en';

    $eyebrow = $isEnglish
        ? 'Inspired By Berber Traditions'
        : 'Inspiré Par Les Traditions Berbères';

    $title = $isEnglish
        ? 'The Story of the Riad'
        : 'L’Histoire Du Riad';

    $paragraphs = $isEnglish
        ? [
            'Nestled between Marrakech and the calm landscapes of the Ourika Valley, Riad Belgika was imagined as a refined retreat where Moroccan soul meets quiet luxury.',
            'Its atmosphere draws from Berber heritage, natural textures, warm light, and the timeless rhythm of traditional hospitality, creating a place that feels both intimate and memorable.',
            'More than a stay, the riad is designed as a sanctuary of beauty, rest, and discretion, where every detail invites you to slow down and reconnect.',
        ]
        : [
            'Niché entre Marrakech et les paysages apaisants de la vallée de l’Ourika, Riad Belgika a été imaginé comme une retraite raffinée où l’âme marocaine rencontre le luxe discret.',
            'Son atmosphère puise dans l’héritage berbère, les matières naturelles, la lumière chaleureuse et le rythme intemporel de l’hospitalité traditionnelle, pour créer un lieu à la fois intime et mémorable.',
            'Plus qu’un séjour, le riad a été pensé comme un sanctuaire de beauté, de repos et de discrétion, où chaque détail invite à ralentir et à se reconnecter.',
        ];

    $sectionImage = $image ?: asset('template/img/about/about_1.png');
@endphp

<section class="rb-about-split">
    <div class="rb-about-split__container">
        <div class="rb-about-split__media rb-reveal">
            <img src="{{ $sectionImage }}" alt="{{ $title }}" class="rb-about-split__image">
        </div>

        <div class="rb-about-split__content rb-reveal rb-reveal--delay">
            <span class="rb-about-split__eyebrow">{{ $eyebrow }}</span>
            <h2 class="rb-about-split__title">{{ $title }}</h2>
            <div class="rb-about-split__divider"></div>

            <div class="rb-about-split__text">
                @foreach ($paragraphs as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>
        </div>
    </div>
</section>
