@extends('layouts.app')

@php
    $isEnglish = app()->getLocale() === 'en';

    $labels = $isEnglish
        ? [
            'title' => ($settings?->site_name ?? 'Riad Belgika') . ' | ' . (is_array($room->title) ? ($room->title[app()->getLocale()] ?? $room->title['fr'] ?? $room->title['en'] ?? reset($room->title)) : ($room->title ?? 'Room')),
            'description' => 'Discover the rooms and suites of Riad Belgika.',
            'eyebrow' => 'Rooms',
            'heading' => 'Our Rooms',
            'intro' => 'Discover our rooms and suites for a refined stay in Marrakech.',
        ]
        : [
            'title' => ($settings?->site_name ?? 'Riad Belgika') . ' | ' . (is_array($room->title) ? ($room->title[app()->getLocale()] ?? $room->title['fr'] ?? $room->title['en'] ?? reset($room->title)) : ($room->title ?? 'Chambre')),
            'description' => 'Découvrez les chambres et suites du Riad Belgika.',
            'eyebrow' => 'Chambres',
            'heading' => 'Nos chambres',
            'intro' => 'Découvrez nos chambres et suites pour un séjour raffiné à Marrakech.',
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

            <div class="row justify-content-center">
                <x-room-card :room="$room" />
            </div>
        </div>
    </div>
@endsection
