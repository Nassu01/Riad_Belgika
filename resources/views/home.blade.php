@extends('layouts.app')

@php
    $isEnglish = app()->getLocale() === 'en';

    $labels = $isEnglish
        ? [
            'title' => ($settings?->site_name ?? 'Riad Belgika') . ' | Home',
            'description' => 'Discover rooms, experiences, and authentic hospitality at Riad Belgika.',
            'rooms_eyebrow' => 'Our Rooms',
            'rooms_heading' => 'Stay With Us',
            'rooms_empty' => 'No rooms are available at the moment.',
            'experiences_eyebrow' => 'Curated Moments',
            'experiences_heading' => 'Experiences',
            'experiences_empty' => 'No experiences are available right now.',
            'reservation_heading' => 'Book Your Stay',
            'reservation_text' => 'Plan your Marrakech escape with direct reservation options and personalized assistance.',
        ]
        : [
            'title' => ($settings?->site_name ?? 'Riad Belgika') . ' | Accueil',
            'description' => 'Découvrez les chambres, les expériences et l’hospitalité authentique du Riad Belgika.',
            'rooms_eyebrow' => 'Nos chambres',
            'rooms_heading' => 'Séjournez chez nous',
            'rooms_empty' => 'Aucune chambre n’est disponible pour le moment.',
            'experiences_eyebrow' => 'Moments choisis',
            'experiences_heading' => 'Expériences',
            'experiences_empty' => 'Aucune expérience n’est disponible pour le moment.',
            'reservation_heading' => 'Réservez votre séjour',
            'reservation_text' => 'Préparez votre escapade à Marrakech grâce à nos options de réservation directe et à notre accompagnement personnalisé.',
        ];
@endphp

@section('title', $labels['title'])
@section('meta_description', $labels['description'])
@section('body_class', 'page-home')

@section('content')
    <x-hero :settings="$settings" />

    @if($storyPage)
        @include('partials.about-story-section', [
            'page' => $storyPage,
            'image' => asset('template/img/about/about_1.png'),
            'variant' => 'riad',
        ])
    @endif

    @if($hostStoryPage)
        @include('partials.about-story-section', [
            'page' => $hostStoryPage,
            'image' => asset('template/img/about/2.png'),
            'variant' => 'host',
        ])
    @endif

    <div class="offers_area">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="section_title text-center mb-100">
                        <span>{{ $labels['rooms_eyebrow'] }}</span>
                        <h3>{{ $labels['rooms_heading'] }}</h3>
                    </div>
                </div>
            </div>

            <div class="row">
                @forelse($rooms as $room)
                    <x-room-card :room="$room" />
                @empty
                    <div class="col-12">
                        <p class="text-center">{{ $labels['rooms_empty'] }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="offers_area">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="section_title text-center mb-100">
                        <span>{{ $labels['experiences_eyebrow'] }}</span>
                        <h3>{{ $labels['experiences_heading'] }}</h3>
                    </div>
                </div>
            </div>

            <div class="row">
                @forelse($experiences as $experience)
                    <x-experience-card :experience="$experience" />
                @empty
                    <div class="col-12">
                        <p class="text-center">{{ $labels['experiences_empty'] }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="forQuery">
        <div class="container">
            <div class="row">
                <div class="col-xl-10 offset-xl-1 col-md-12">
                    <div class="Query_border">
                        <div class="row align-items-center">
                            <div class="col-xl-8 col-md-8">
                                <div class="Query_text">
                                    <h3>{{ $labels['reservation_heading'] }}</h3>
                                    <p>{{ $labels['reservation_text'] }}</p>
                                </div>
                            </div>

                            <div class="col-xl-4 col-md-4">
                                <div class="phone_num text-md-right">
                                    <a href="{{ route('reservation.index') }}" class="boxed-btn3">
                                        {{ $labels['reservation_heading'] }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
