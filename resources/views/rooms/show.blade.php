@extends('layouts.app')

@php
    $locale = app()->getLocale();
    $isEnglish = $locale === 'en';

    $translate = function ($value) use ($locale) {
        if (is_array($value)) {
            return $value[$locale] ?? $value['fr'] ?? $value['en'] ?? reset($value);
        }

        return $value;
    };

    $roomTitle = trim((string) ($translate($room->title) ?? ($isEnglish ? 'Room' : 'Chambre')));
    $shortDescription = trim((string) ($translate($room->short_description) ?? ''));
    $description = trim((string) ($translate($room->description) ?? ''));
    $galleryImages = is_array($room->gallery_images ?? null) ? array_values(array_filter($room->gallery_images)) : [];
    $fallbackImages = [
        asset('template/img/offers/1.png'),
        asset('template/img/offers/2.png'),
        asset('template/img/offers/3.png'),
    ];
    $fallbackIndex = $room->id ? (($room->id - 1) % count($fallbackImages)) : 0;
    $heroImage = !empty($room->featured_image)
        ? asset($room->featured_image)
        : (!empty($galleryImages[0]) ? asset($galleryImages[0]) : $fallbackImages[$fallbackIndex]);

    $details = array_values(array_filter([
        $room->capacity ? [
            'label' => $isEnglish ? 'Guests' : 'Voyageurs',
            'value' => $room->capacity,
        ] : null,
        !empty($room->size) ? [
            'label' => $isEnglish ? 'Size' : 'Surface',
            'value' => trim((string) $room->size),
        ] : null,
        !empty($room->price_note) ? [
            'label' => $isEnglish ? 'Rate' : 'Tarif',
            'value' => trim((string) $room->price_note),
        ] : null,
    ]));

    $labels = $isEnglish
        ? [
            'title' => ($settings?->site_name ?? 'Riad Belgika') . ' | ' . $roomTitle,
            'description' => 'Discover the rooms and suites of Riad Belgika.',
            'eyebrow' => 'Refined Sanctuary',
            'overview' => 'Overview',
            'details' => 'Room Details',
            'reserve' => 'Reserve Your Stay',
        ]
        : [
            'title' => ($settings?->site_name ?? 'Riad Belgika') . ' | ' . $roomTitle,
            'description' => 'Découvrez les chambres et suites du Riad Belgika.',
            'eyebrow' => 'Sanctuaire raffiné',
            'overview' => 'Aperçu',
            'details' => 'Informations chambre',
            'reserve' => 'Réserver votre séjour',
        ];
@endphp

@section('title', $labels['title'])
@section('meta_description', $labels['description'])
@section('body_class', 'page-rooms')

@section('content')
    <section class="rb-room-show">
        <div class="rb-room-show__hero" style="background-image: url('{{ $heroImage }}');">
            <div class="rb-room-show__hero-overlay"></div>

            <div class="rb-room-show__hero-shell">
                <div class="rb-room-show__hero-copy rb-reveal">
                    <span class="rb-room-show__eyebrow">{{ $labels['eyebrow'] }}</span>
                    <h1 class="rb-room-show__title">{{ $roomTitle }}</h1>

                    @if($shortDescription !== '')
                        <p class="rb-room-show__intro">{{ $shortDescription }}</p>
                    @endif

                    @if($details)
                        <div class="rb-room-show__hero-meta">
                            @foreach($details as $detail)
                                <span class="rb-room-show__hero-meta-item">{{ $detail['value'] }} {{ $detail['label'] }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="rb-room-show__content">
            <div class="rb-room-show__shell">
                <div class="rb-room-show__main rb-reveal">
                    <span class="rb-room-show__section-label">{{ $labels['overview'] }}</span>

                    @if($description !== '')
                        <div class="rb-room-show__description">
                            @foreach(preg_split("/(\r\n|\n|\r){2,}/", $description) as $paragraph)
                                @if(trim($paragraph) !== '')
                                    <p>{!! nl2br(e(trim($paragraph))) !!}</p>
                                @endif
                            @endforeach
                        </div>
                    @elseif($shortDescription !== '')
                        <div class="rb-room-show__description">
                            <p>{{ $shortDescription }}</p>
                        </div>
                    @endif

                    @if($galleryImages)
                        <div class="rb-room-show__gallery">
                            @foreach(array_slice($galleryImages, 0, 3) as $galleryImage)
                                <div class="rb-room-show__gallery-item">
                                    <img src="{{ asset($galleryImage) }}" alt="{{ $roomTitle }}" class="rb-room-show__gallery-image">
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <aside class="rb-room-show__sidebar rb-reveal rb-reveal--delay">
                    <div class="rb-room-show__panel">
                        <span class="rb-room-show__section-label">{{ $labels['details'] }}</span>

                        @if($details)
                            <div class="rb-room-show__facts">
                                @foreach($details as $detail)
                                    <div class="rb-room-show__fact">
                                        <span class="rb-room-show__fact-label">{{ $detail['label'] }}</span>
                                        <strong class="rb-room-show__fact-value">{{ $detail['value'] }}</strong>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <a href="{{ route('reservation.index') }}" class="rb-room-show__cta">
                            {{ $labels['reserve'] }}
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
