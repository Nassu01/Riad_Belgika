@php
    $locale = app()->getLocale();
    $isEnglish = $locale === 'en';

    $siteName = $settings?->site_name ?? 'Riad Belgika';

    $tagline = is_array($settings?->site_tagline)
        ? ($settings->site_tagline[$locale] ?? $settings->site_tagline['fr'] ?? $settings->site_tagline['en'] ?? reset($settings->site_tagline))
        : ($settings?->site_tagline ?? null);

    $slides = [
        [
            'class' => 'slider_bg_1',
            'title' => $siteName,
            'text' => $tagline ?: ($isEnglish ? 'An authentic stay in the heart of Marrakech' : 'Un séjour authentique au cœur de Marrakech'),
        ],
        [
            'class' => 'slider_bg_2',
            'title' => $isEnglish ? 'Life is Beautiful' : 'La vie est belle',
            'text' => $isEnglish ? 'Discover elegance, calm, and Moroccan hospitality' : 'Découvrez l’élégance, le calme et l’hospitalité marocaine',
        ],
    ];
@endphp

<div class="slider_area">
    <div class="slider_active owl-carousel">
        @foreach($slides as $slide)
            <div class="single_slider d-flex align-items-center justify-content-center {{ $slide['class'] }}">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="slider_text text-center">
                                <h3>{{ $slide['title'] }}</h3>
                                <p>{{ $slide['text'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>