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

    $labels = $isEnglish
        ? [
            'title' => ($settings?->site_name ?? 'Riad Belgika') . ' | Rooms',
            'description' => 'Discover our rooms and suites at Riad Belgika.',
            'eyebrow' => 'Refined Sanctuaries',
            'heading' => 'Suites & Rooms',
            'intro' => 'Each room balances quiet luxury, Moroccan character, and contemporary comfort for a stay shaped by calm and detail.',
            'empty' => 'No rooms are available at the moment.',
            'count' => 'Selected spaces',
        ]
        : [
            'title' => ($settings?->site_name ?? 'Riad Belgika') . ' | Chambres',
            'description' => 'Découvrez nos chambres et suites à Riad Belgika.',
            'eyebrow' => 'Sanctuaires raffinés',
            'heading' => 'Suites & Chambres',
            'intro' => 'Chaque chambre unit luxe discret, caractère marocain et confort contemporain pour un séjour pensé dans le calme et le détail.',
            'empty' => 'Aucune chambre n’est disponible pour le moment.',
            'count' => 'Espaces sélectionnés',
        ];

    $roomCount = $rooms->count();
    $featuredRoom = $rooms->first();
    $featuredImage = !empty($featuredRoom?->featured_image)
        ? asset($featuredRoom->featured_image)
        : asset('template/img/banner/about_banner.png');
    $featuredTitle = $featuredRoom
        ? trim((string) ($translate($featuredRoom->title) ?? ($isEnglish ? 'Signature room' : 'Chambre signature')))
        : ($isEnglish ? 'Quiet elegance in Marrakech' : 'Une élégance paisible à Marrakech');
@endphp

@section('title', $labels['title'])
@section('meta_description', $labels['description'])
@section('body_class', 'page-rooms')

@section('content')
    <section class="rb-rooms-page">
        <div class="rb-rooms-page__hero">
            <div class="rb-rooms-page__hero-overlay"></div>
            <div class="rb-rooms-page__hero-shell">
                <div class="rb-rooms-page__hero-copy rb-reveal">
                    <span class="rb-rooms-page__eyebrow">{{ $labels['eyebrow'] }}</span>
                    <h1 class="rb-rooms-page__title">{{ $labels['heading'] }}</h1>
                    <div class="rb-rooms-page__divider"></div>
                    <p class="rb-rooms-page__intro">{{ $labels['intro'] }}</p>
                    <div class="rb-rooms-page__count">
                        <span>{{ $roomCount }}</span>
                        <small>{{ $labels['count'] }}</small>
                    </div>
                </div>

                <div class="rb-rooms-page__hero-media rb-reveal rb-reveal--delay">
                    <div class="rb-rooms-page__hero-frame">
                        <img src="{{ $featuredImage }}" alt="{{ $featuredTitle }}" class="rb-rooms-page__hero-image">
                    </div>
                </div>
            </div>
        </div>

        <div class="rb-rooms-page__listing">
            <div class="container">
                <div class="row">
                    @forelse($rooms as $room)
                        <x-room-card :room="$room" />
                    @empty
                        <div class="col-12">
                            <p class="rb-rooms-page__empty">{{ $labels['empty'] }}</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
@endsection
