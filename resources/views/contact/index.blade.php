@extends('layouts.app')

@php
    $isEnglish = app()->getLocale() === 'en';

    $labels = $isEnglish
        ? [
            'title' => 'Contact | Riad Belgika',
            'description' => 'Contact Riad Belgika for any question or request.',
            'eyebrow' => 'Contact',
            'heading' => 'Contact',
            'intro' => 'We are at your disposal for any information request.',
            'info_title' => 'Information',
            'form_title' => 'Send a Message',
            'email' => 'Email',
            'phone' => 'Phone',
            'address' => 'Address',
            'maps' => 'View on Google Maps',
            'success' => 'Your message has been sent successfully.',
            'name' => 'Full Name',
            'subject' => 'Subject',
            'message' => 'Message',
            'submit' => 'Send Message',
        ]
        : [
            'title' => 'Contact | Riad Belgika',
            'description' => 'Contactez Riad Belgika pour toute question ou demande.',
            'eyebrow' => 'Contact',
            'heading' => 'Contact',
            'intro' => 'Nous sommes à votre disposition pour toute demande d’information.',
            'info_title' => 'Informations',
            'form_title' => 'Envoyer un message',
            'email' => 'Email',
            'phone' => 'Téléphone',
            'address' => 'Adresse',
            'maps' => 'Voir sur Google Maps',
            'success' => 'Votre message a été envoyé avec succès.',
            'name' => 'Nom complet',
            'subject' => 'Sujet',
            'message' => 'Message',
            'submit' => 'Envoyer',
        ];
@endphp

@section('title', $labels['title'])
@section('meta_description', $labels['description'])
@section('body_class', 'page-contact')

@section('content')
    <section class="reservation-page contact-page">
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

            <div class="contact-page__grid">
                <div class="reservation-page__card contact-page__info js-reveal">
                    <x-section-title
                        :title="$labels['info_title']"
                        align="left"
                    />

                    <div class="contact-page__info-list">
                        @if(!empty($settings?->contact_email))
                            <p>
                                <strong>{{ $labels['email'] }}:</strong>
                                <a href="mailto:{{ $settings->contact_email }}">{{ $settings->contact_email }}</a>
                            </p>
                        @endif

                        @if(!empty($settings?->contact_phone))
                            <p>
                                <strong>{{ $labels['phone'] }}:</strong>
                                <a href="tel:{{ preg_replace('/\s+/', '', $settings->contact_phone) }}">{{ $settings->contact_phone }}</a>
                            </p>
                        @endif

                        @if(!empty($settings?->contact_address))
                            <p>
                                <strong>{{ $labels['address'] }}:</strong>
                                <span>{{ $settings->contact_address }}</span>
                            </p>
                        @endif
                    </div>

                    @if(!empty($settings?->google_maps_url))
                        <div class="contact-page__info-action">
                            <a
                                href="{{ $settings->google_maps_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn-outline-gold"
                            >
                                {{ $labels['maps'] }}
                            </a>
                        </div>
                    @endif
                </div>

                <div class="reservation-page__card contact-page__form js-reveal js-reveal--delay-1">
                    <x-section-title
                        :title="$labels['form_title']"
                        align="left"
                    />

                    @if(session('success'))
                        <div class="form-alert form-alert--success">
                            {{ session('success') ?: $labels['success'] }}
                        </div>
                    @endif

                    <form action="{{ route('contact.store') }}" method="POST" class="reservation-form">
                        @csrf

                        <div class="reservation-form__grid">
                            <div class="form-group">
                                <label for="name">{{ $labels['name'] }}</label>
                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name') }}"
                                    required
                                >
                                @error('name')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="email">{{ $labels['email'] }}</label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                >
                                @error('email')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="phone">{{ $labels['phone'] }}</label>
                                <input
                                    type="text"
                                    id="phone"
                                    name="phone"
                                    value="{{ old('phone') }}"
                                >
                                @error('phone')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="subject">{{ $labels['subject'] }}</label>
                                <input
                                    type="text"
                                    id="subject"
                                    name="subject"
                                    value="{{ old('subject') }}"
                                >
                                @error('subject')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="message">{{ $labels['message'] }}</label>
                            <textarea
                                id="message"
                                name="message"
                                rows="6"
                                required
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
        </div>
    </section>
@endsection