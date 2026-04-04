@extends('layouts.app')

@php
    $isEnglish = app()->getLocale() === 'en';

    $labels = $isEnglish
        ? [
            'title' => ($settings?->site_name ?? 'Riad Belgika') . ' | Rooms',
            'description' => 'Discover the rooms and suites of Riad Belgika.',
            'eyebrow' => 'Rooms',
            'heading' => 'Our Rooms',
            'intro' => 'Discover our rooms and suites for a refined stay in Marrakech.',
            'empty' => 'No rooms are available at the moment.',
        ]
        : [
            'title' => ($settings?->site_name ?? 'Riad Belgika') . ' | Chambres',
            'description' => 'Découvrez les chambres et suites du Riad Belgika.',
            'eyebrow' => 'Chambres',
            'heading' => 'Nos chambres',
            'intro' => 'Découvrez nos chambres et suites pour un séjour raffiné à Marrakech.',
            'empty' => 'Aucune chambre disponible pour le moment.',
        ];
@endphp

@section('title', $labels['title'])
@section('meta_description', $labels['description'])
@section('body_class', 'page-rooms')

@section('content')
    <section class="page-section page-section--light rooms-page">
        <div class="container">
            <div class="rooms-page__heading js-reveal">
                <x-section-title
                    :eyebrow="$labels['eyebrow']"
                    :title="$labels['heading']"
                    align="center"
                />

                <p class="rooms-page__intro">
                    {{ $labels['intro'] }}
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
                        {{ $labels['empty'] }}
                    </p>
                @endforelse
            </div>
        </div>
    </section>
@endsection