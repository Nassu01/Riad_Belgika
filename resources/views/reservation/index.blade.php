@extends('layouts.app')

@php
    $isEnglish = app()->getLocale() === 'en';

    $labels = $isEnglish
        ? [
            'title' => ($settings?->site_name ?? 'Riad Belgika') . ' | Reservation',
            'description' => 'Reserve your stay via WhatsApp, Booking.com, Airbnb, or send a reservation request form.',
            'eyebrow' => 'Reserve your escape',
            'heading' => 'Reserve Your Stay',
            'intro' => 'Book directly or contact us instantly via WhatsApp for a personalized experience.',
            'or' => 'OR',
            'subject' => 'Reservation request',
            'name' => 'Full Name',
            'email' => 'Email Address',
            'phone' => 'Phone Number',
            'message' => 'Message',
            'message_placeholder' => 'Tell us your dates, number of guests, room preference, and any special request.',
            'submit' => 'Send Reservation Request',
            'success' => 'Your message has been sent successfully.',
        ]
        : [
            'title' => ($settings?->site_name ?? 'Riad Belgika') . ' | Réservation',
            'description' => 'Réservez votre séjour via WhatsApp, Booking.com, Airbnb, ou envoyez une demande de réservation.',
            'eyebrow' => 'Réservez votre escapade',
            'heading' => 'Réservez Votre Séjour',
            'intro' => 'Réservez directement ou contactez-nous instantanément via WhatsApp pour une expérience personnalisée.',
            'or' => 'OU',
            'subject' => 'Demande de réservation',
            'name' => 'Nom complet',
            'email' => 'Adresse email',
            'phone' => 'Téléphone',
            'message' => 'Message',
            'message_placeholder' => 'Indiquez vos dates, le nombre de voyageurs, la chambre souhaitée et toute demande particulière.',
            'submit' => 'Envoyer la demande',
            'success' => 'Votre message a été envoyé avec succès.',
        ];
@endphp

@section('title', $labels['title'])
@section('meta_description', $labels['description'])
@section('body_class', 'page-reservation')

@section('content')
    <section class="reservation-page">
        <div class="reservation-page__container">
            <div class="reservation-page__heading js-reveal">
                <x-section-title
                    :eyebrow="$labels['eyebrow']"
                    :title="$labels['heading']"
                    align="center"
                />

                <p class="reservation-page__intro">
                    {{ $labels['intro'] }}
                </p>
            </div>

            <div class="reservation-page__card js-reveal js-reveal--delay-1">
                <x-reservation-buttons />

                <div class="reservation-divider">
                    <span>{{ $labels['or'] }}</span>
                </div>

                @if(session('success'))
                    <div class="form-alert form-alert--success">
                        {{ session('success') ?: $labels['success'] }}
                    </div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST" class="reservation-form">
                    @csrf

                    <input type="hidden" name="subject" value="{{ $labels['subject'] }}">

                    <div class="reservation-form__grid">
                        <div class="form-group">
                            <label for="reservation_name">{{ $labels['name'] }}</label>
                            <input
                                type="text"
                                id="reservation_name"
                                name="name"
                                value="{{ old('name') }}"
                                required
                            >
                            @error('name')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="reservation_email">{{ $labels['email'] }}</label>
                            <input
                                type="email"
                                id="reservation_email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                            >
                            @error('email')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="reservation_phone">{{ $labels['phone'] }}</label>
                            <input
                                type="text"
                                id="reservation_phone"
                                name="phone"
                                value="{{ old('phone') }}"
                            >
                            @error('phone')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="reservation_message">{{ $labels['message'] }}</label>
                        <textarea
                            id="reservation_message"
                            name="message"
                            rows="6"
                            required
                            placeholder="{{ $labels['message_placeholder'] }}"
                        >{{ old('message') }}</textarea>
                        @error('message')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="reservation-submit-btn">
                        {{ $labels['submit'] }}
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection