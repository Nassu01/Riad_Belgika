@extends('layouts.app')

@php
    $isEnglish = app()->getLocale() === 'en';

    $useExperienceCarousel = $experiences->count() > 3;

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
        ];
@endphp

@section('title', $labels['title'])
@section('meta_description', $labels['description'])
@section('body_class', 'page-home')

@section('content')
    <x-hero :settings="$settings" />

    @if($storyPage)
        <div id="about">
            @include('partials.about-story-section', [
                'page' => $storyPage,
                'image' => asset('template/img/about/about_1.png'),
                'variant' => 'riad',
            ])
        </div>
    @endif

    @if($hostStoryPage)
        @include('partials.about-story-section', [
            'page' => $hostStoryPage,
            'image' => asset('template/img/about/2.png'),
            'variant' => 'host',
        ])
    @endif

    <x-rooms-showcase
        :rooms="$rooms"
        :heading="$labels['rooms_heading']"
        :eyebrow="$labels['rooms_eyebrow']"
        :empty="$labels['rooms_empty']"
    />

    <section id="services" class="rb-exp-section">
        <div class="rb-exp-section__container">
            <div class="rb-exp-section__heading rb-reveal">
                <span class="rb-exp-section__eyebrow">{{ $labels['experiences_eyebrow'] }}</span>
                <h2 class="rb-exp-section__title">{{ $labels['experiences_heading'] }}</h2>
                <div class="rb-exp-section__divider"></div>
                <p class="rb-exp-section__intro">
                    {{ $isEnglish
                        ? 'Intimate experiences shaped by Marrakech, crafted with the same sense of calm, hospitality, and refinement as the riad itself.'
                        : 'Des expériences intimes inspirées par Marrakech, pensées avec le même sens du calme, de l’hospitalité et du raffinement que le riad lui-même.' }}
                </p>
            </div>

            <div class="{{ $useExperienceCarousel ? 'rb-exp-section__carousel owl-carousel' : 'rb-exp-section__grid' }}">
                    @forelse($experiences as $experience)
                        <x-experience-card :experience="$experience" :layout="$useExperienceCarousel ? 'carousel' : 'grid'" />
                    @empty
                        <p class="rb-exp-section__empty">{{ $labels['experiences_empty'] }}</p>
                    @endforelse
            </div>
        </div>
    </section>
    <x-reservation-section :settings="$settings" embedded />
    <x-contact-section :settings="$settings" section-id="contact" />
@endsection
