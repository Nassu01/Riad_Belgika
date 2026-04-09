@extends('layouts.app')

@php
    $locale = app()->getLocale();

    $labels = match ($locale) {
        'en' => [
            'title' => ($settings?->site_name ?? 'Riad Belgika') . ' | Home',
            'description' => 'Discover rooms, experiences, and authentic hospitality at Riad Belgika.',
            'rooms_eyebrow' => 'Our Rooms',
            'rooms_heading' => 'Stay With Us',
            'rooms_empty' => 'No rooms are available at the moment.',
            'experiences_eyebrow' => 'Curated Moments',
            'experiences_heading' => 'Experiences',
            'experiences_empty' => 'No experiences are available right now.',
            'experiences_intro' => 'Intimate experiences shaped by Marrakech, crafted with the same sense of calm, hospitality, and refinement as the riad itself.',
        ],
        'ar' => [
            'title' => ($settings?->site_name ?? 'Riad Belgika') . ' | الرئيسية',
            'description' => 'اكتشف الغرف والتجارب وكرم الضيافة الأصيل في رياض بلجيكا.',
            'rooms_eyebrow' => 'غرفنا',
            'rooms_heading' => 'أقم معنا',
            'rooms_empty' => 'لا توجد غرف متاحة حالياً.',
            'experiences_eyebrow' => 'لحظات مختارة',
            'experiences_heading' => 'التجارب',
            'experiences_empty' => 'لا توجد تجارب متاحة حالياً.',
            'experiences_intro' => 'تجارب حميمة تستلهم روح مراكش، بصيغت بالهدوء والضيافة والرقي نفسه الذي يميز الرياض.',
        ],
        default => [
            'title' => ($settings?->site_name ?? 'Riad Belgika') . ' | Accueil',
            'description' => 'Découvrez les chambres, les expériences et l’hospitalité authentique du Riad Belgika.',
            'rooms_eyebrow' => 'Nos chambres',
            'rooms_heading' => 'Séjournez chez nous',
            'rooms_empty' => 'Aucune chambre n’est disponible pour le moment.',
            'experiences_eyebrow' => 'Moments choisis',
            'experiences_heading' => 'Expériences',
            'experiences_empty' => 'Aucune expérience n’est disponible pour le moment.',
            'experiences_intro' => 'Des expériences intimes inspirées par Marrakech, pensées avec le même sens du calme, de l’hospitalité et du raffinement que le riad lui-même.',
        ],
    };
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
        :intro="$labels['experiences_intro']"
    />
    <x-reservation-section :settings="$settings" embedded />
    <x-contact-section :settings="$settings" section-id="contact" />
@endsection
