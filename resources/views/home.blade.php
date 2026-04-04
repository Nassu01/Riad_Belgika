@extends('layouts.app')

@php
    $isEnglish = app()->getLocale() === 'en';

    $rooms = collect($rooms ?? []);
    $experiences = collect($experiences ?? []);

    $labels = $isEnglish
        ? [
            'title' => ($settings?->site_name ?? 'Riad Belgika') . ' | Home',

            'about_eyebrow' => 'About',
            'about_title' => 'A Refined Escape in Marrakech',
            'about_text' => 'Discover a place where Moroccan charm, calm atmosphere, and warm hospitality come together for an unforgettable stay.',
            'about_button' => 'Discover Our Story',

            'rooms_eyebrow' => 'Rooms',
            'rooms_title' => 'Our Rooms',
            'rooms_intro' => 'Elegant rooms and suites designed for comfort, serenity, and authentic riad living.',
            'rooms_button' => 'View All Rooms',
            'rooms_empty' => 'No rooms are available at the moment.',

            'experiences_eyebrow' => 'Curated Moments',
            'experiences_title' => 'Experiences',
            'experiences_intro' => 'Enjoy authentic moments and memorable activities during your stay at Riad Belgika.',
            'experiences_button' => 'View All Experiences',
            'experiences_empty' => 'No experiences are available at the moment.',

            'reservation_eyebrow' => 'Reserve your escape',
            'reservation_title' => 'Plan Your Stay',
            'reservation_text' => 'Reserve directly through WhatsApp, Booking.com, Airbnb, or send us a personalized request.',
            'reservation_button' => 'Reserve Now',
        ]
        : [
            'title' => ($settings?->site_name ?? 'Riad Belgika') . ' | Accueil',

            'about_eyebrow' => 'À propos',
            'about_title' => 'Une parenthèse raffinée à Marrakech',
            'about_text' => 'Découvrez un lieu où le charme marocain, l’atmosphère paisible et l’hospitalité chaleureuse se rencontrent pour offrir un séjour inoubliable.',
            'about_button' => 'Découvrir notre histoire',

            'rooms_eyebrow' => 'Chambres',
            'rooms_title' => 'Nos chambres',
            'rooms_intro' => 'Des chambres et suites élégantes pensées pour le confort, la sérénité et l’authenticité du riad.',
            'rooms_button' => 'Voir toutes les chambres',
            'rooms_empty' => 'Aucune chambre disponible pour le moment.',

            'experiences_eyebrow' => 'Moments choisis',
            'experiences_title' => 'Expériences',
            'experiences_intro' => 'Vivez des instants authentiques et des activités mémorables pendant votre séjour au Riad Belgika.',
            'experiences_button' => 'Voir toutes les expériences',
            'experiences_empty' => 'Aucune expérience disponible pour le moment.',

            'reservation_eyebrow' => 'Réservez votre escapade',
            'reservation_title' => 'Préparez votre séjour',
            'reservation_text' => 'Réservez directement via WhatsApp, Booking.com, Airbnb, ou envoyez-nous une demande personnalisée.',
            'reservation_button' => 'Réserver maintenant',
        ];

    $experienceIcons = ['mountain', 'sparkles', 'cup'];
@endphp

@section('title', $labels['title'])
@section('body_class', 'page-home')

@section('content')
    {{-- Hero component --}}
    <x-hero />

    {{-- About Preview --}}
    <section class="page-section page-section--light home-about-preview">
        <div class="container">
            <div class="home-about-preview__grid">
                <div class="home-about-preview__media js-reveal">
                    <img
                        src="{{ asset('images/story-riad.jpg') }}"
                        alt="{{ $labels['about_title'] }}"
                        loading="lazy"
                    >
                </div>

                <div class="home-about-preview__content js-reveal js-reveal--delay-1">
                    <x-section-title
                        :eyebrow="$labels['about_eyebrow']"
                        :title="$labels['about_title']"
                        align="left"
                    />

                    <p class="home-about-preview__text">
                        {{ $labels['about_text'] }}
                    </p>

                    <a href="{{ url('/about/story') }}" class="story-link-btn">
                        {{ $labels['about_button'] }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Rooms Preview --}}
    <section class="page-section page-section--soft home-rooms-preview">
        <div class="container">
            <div class="rooms-page__heading js-reveal">
                <x-section-title
                    :eyebrow="$labels['rooms_eyebrow']"
                    :title="$labels['rooms_title']"
                    align="center"
                />

                <p class="rooms-page__intro">
                    {{ $labels['rooms_intro'] }}
                </p>
            </div>

            <div class="rooms-grid">
                @forelse($rooms as $room)
                    <x-room-card
                        :room="$room"
                        class="js-reveal {{ $loop->iteration > 1 ? 'js-reveal--delay-' . min($loop->iteration - 1, 4) : '' }}"
                    />
                @empty
                    <p class="rooms-empty js-reveal">
                        {{ $labels['rooms_empty'] }}
                    </p>
                @endforelse
            </div>

            <div class="home-section-action js-reveal js-reveal--delay-2">
                <a href="{{ url('/rooms') }}" class="btn-outline-gold">
                    {{ $labels['rooms_button'] }}
                </a>
            </div>
        </div>
    </section>

    {{-- Experiences Preview --}}
    <section class="experiences-section home-experiences-preview">
        <div class="experiences-section__container">
            <div class="js-reveal">
                <x-section-title
                    :eyebrow="$labels['experiences_eyebrow']"
                    :title="$labels['experiences_title']"
                    align="center"
                />
            </div>

            <p class="home-experiences-preview__intro js-reveal js-reveal--delay-1">
                {{ $labels['experiences_intro'] }}
            </p>

            <div class="experiences-grid">
                @forelse($experiences as $experience)
                    <x-experience-card
                        :experience="$experience"
                        :icon="$experienceIcons[$loop->index % count($experienceIcons)]"
                        class="js-reveal {{ $loop->iteration > 1 ? 'js-reveal--delay-' . min($loop->iteration - 1, 4) : '' }}"
                    />
                @empty
                    <p class="experiences-empty js-reveal">
                        {{ $labels['experiences_empty'] }}
                    </p>
                @endforelse
            </div>

            <div class="home-section-action js-reveal js-reveal--delay-2">
                <a href="{{ url('/experience') }}" class="btn-outline-gold home-section-action__btn--light">
                    {{ $labels['experiences_button'] }}
                </a>
            </div>
        </div>
    </section>

    {{-- Reservation CTA --}}
    <section class="page-section page-section--light home-reservation-cta">
        <div class="container">
            <div class="home-reservation-cta__card js-reveal">
                <x-section-title
                    :eyebrow="$labels['reservation_eyebrow']"
                    :title="$labels['reservation_title']"
                    align="center"
                />

                <p class="home-reservation-cta__text">
                    {{ $labels['reservation_text'] }}
                </p>

                <div class="home-reservation-cta__actions">
                    <a href="{{ url('/reservation') }}" class="hero-btn home-reservation-cta__btn">
                        {{ $labels['reservation_button'] }}
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection