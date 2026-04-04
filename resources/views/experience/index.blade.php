
@extends('layouts.app')

@php
    $isEnglish = app()->getLocale() === 'en';

    $labels = $isEnglish
        ? [
            'title' => ($settings?->site_name ?? 'Riad Belgika') . ' | Experiences',
            'description' => 'Discover curated moments and authentic experiences at Riad Belgika.',
            'eyebrow' => 'Curated Moments',
            'heading' => 'Experiences',
            'empty' => 'No experiences available right now.',
        ]
        : [
            'title' => ($settings?->site_name ?? 'Riad Belgika') . ' | Expériences',
            'description' => 'Découvrez des moments soigneusement pensés et des expériences authentiques à Riad Belgika.',
            'eyebrow' => 'Moments choisis',
            'heading' => 'Expériences',
            'empty' => 'Aucune expérience n’est disponible pour le moment.',
        ];

    $icons = ['mountain', 'sparkles', 'cup', 'users'];
@endphp

@section('title', $labels['title'])
@section('meta_description', $labels['description'])
@section('body_class', 'page-experience')

@section('content')
    <section class="experiences-section">
        <div class="experiences-section__container">
            <div class="js-reveal">
                <x-section-title
                    :eyebrow="$labels['eyebrow']"
                    :title="$labels['heading']"
                    align="center"
                />
            </div>

            <div class="experiences-grid">
                @forelse($experiences as $experience)
                    <x-experience-card
                        :experience="$experience"
                        :icon="$icons[$loop->index % count($icons)]"
                        class="js-reveal {{ $loop->iteration > 1 ? 'js-reveal--delay-' . min($loop->iteration - 1, 4) : '' }}"
                    />
                @empty
                    <p class="experiences-empty js-reveal">
                        {{ $labels['empty'] }}
                    </p>
                @endforelse
            </div>
        </div>
    </section>
@endsection