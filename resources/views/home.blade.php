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

    <x-experiences-showcase
        :experiences="$experiences"
        :heading="$labels['experiences_heading']"
        :eyebrow="$labels['experiences_eyebrow']"
        :empty="$labels['experiences_empty']"
        :intro="$isEnglish
            ? 'Intimate experiences shaped by Marrakech, crafted with the same sense of calm, hospitality, and refinement as the riad itself.'
            : 'Des experiences intimes inspirees par Marrakech, pensees avec le meme sens du calme, de l hospitalite et du raffinement que le riad lui-meme.'"
    />
    <x-reservation-section :settings="$settings" embedded />
    <x-contact-section :settings="$settings" section-id="contact" />
@endsection
