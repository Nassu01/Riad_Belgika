@extends('layouts.app')

@php
    $locale = app()->getLocale();

    $labels = match ($locale) {
        'en' => [
            'title' => ($settings?->site_name ?? 'Riad Belgika') . ' | Experiences',
            'description' => 'Discover curated moments and authentic experiences at Riad Belgika.',
            'eyebrow' => 'Curated Moments',
            'heading' => 'Experiences',
            'empty' => 'No experiences available right now.',
        ],
        'ar' => [
            'title' => ($settings?->site_name ?? 'Riad Belgika') . ' | ???????',
            'description' => '????? ????? ?????? ?????? ????? ?? ???? ??????.',
            'eyebrow' => '????? ??????',
            'heading' => '???????',
            'empty' => '?? ???? ????? ????? ??????.',
        ],
        default => [
            'title' => ($settings?->site_name ?? 'Riad Belgika') . ' | Expériences',
            'description' => 'Découvrez des moments soigneusement pensés et des expériences authentiques à Riad Belgika.',
            'eyebrow' => 'Moments choisis',
            'heading' => 'Expériences',
            'empty' => 'Aucune expérience n’est disponible pour le moment.',
        ],
    };
@endphp

@section('title', $labels['title'])
@section('meta_description', $labels['description'])
@section('body_class', 'page-experience')

@section('content')
    <div class="offers_area">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="section_title text-center mb-100">
                        <span>{{ $labels['eyebrow'] }}</span>
                        <h3>{{ $labels['heading'] }}</h3>
                    </div>
                </div>
            </div>

            <div class="row">
                @forelse($experiences as $experience)
                    <x-experience-card :experience="$experience" />
                @empty
                    <div class="col-12">
                        <p class="text-center">{{ $labels['empty'] }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
