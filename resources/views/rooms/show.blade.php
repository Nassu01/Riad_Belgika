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
    <div class="offers_area">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="section_title text-center mb-100">
                        <span>{{ $labels['eyebrow'] }}</span>
                        <h3>{{ $labels['heading'] }}</h3>
                        <p>{{ $labels['intro'] }}</p>
                    </div>
                </div>
            </div>

            <div class="row">
                @forelse($rooms as $room)
                    <x-room-card :room="$room" />
                @empty
                    <div class="col-12">
                        <p class="text-center">{{ $labels['empty'] }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection