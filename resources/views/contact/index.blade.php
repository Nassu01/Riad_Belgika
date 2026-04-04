@extends('layouts.app')

@php
    $isEnglish = app()->getLocale() === 'en';

    $labels = $isEnglish
        ? [
            'title' => ($settings?->site_name ?? 'Riad Belgika') . ' | Contact',
            'description' => 'Contact Riad Belgika for any question or request.',
            'hero_title' => 'Get in Touch',
            'heading' => 'Get in Touch',
            'email' => 'Email',
            'phone' => 'Phone',
            'address' => 'Address',
            'subject' => 'Subject',
            'message' => 'Message',
            'name' => 'Enter your name',
            'email_placeholder' => 'Email',
            'subject_placeholder' => 'Enter Subject',
            'message_placeholder' => 'Enter Message',
            'submit' => 'Send',
            'success' => 'Your message has been sent successfully.',
            'maps' => 'View on Google Maps',
            'phone_help' => 'Contact us directly',
            'email_help' => 'Send us your query anytime!',
        ]
        : [
            'title' => ($settings?->site_name ?? 'Riad Belgika') . ' | Contact',
            'description' => 'Contactez Riad Belgika pour toute question ou demande.',
            'hero_title' => 'Contact',
            'heading' => 'Contactez-nous',
            'email' => 'Email',
            'phone' => 'Téléphone',
            'address' => 'Adresse',
            'subject' => 'Sujet',
            'message' => 'Message',
            'name' => 'Entrez votre nom',
            'email_placeholder' => 'Email',
            'subject_placeholder' => 'Entrez le sujet',
            'message_placeholder' => 'Entrez votre message',
            'submit' => 'Envoyer',
            'success' => 'Votre message a été envoyé avec succès.',
            'maps' => 'Voir sur Google Maps',
            'phone_help' => 'Contactez-nous directement',
            'email_help' => 'Envoyez-nous votre demande à tout moment !',
        ];
@endphp

@section('title', $labels['title'])
@section('meta_description', $labels['description'])
@section('body_class', 'page-contact')

@section('content')
    <div class="bradcam_area breadcam_bg_2">
        <h3>{{ $labels['hero_title'] }}</h3>
    </div>

    <section class="contact-section">
        <div class="container">
            @if(!empty($settings?->google_maps_url))
                <div class="d-none d-sm-block mb-5 pb-4">
                    <div class="map-placeholder text-center p-5" style="background: #f5f5f5;">
                        <a
                            href="{{ $settings->google_maps_url }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="boxed-btn3"
                        >
                            {{ $labels['maps'] }}
                        </a>
                    </div>
                </div>
            @endif

            <div class="row">
                <div class="col-12">
                    <h2 class="contact-title">{{ $labels['heading'] }}</h2>
                </div>

                <div class="col-lg-8">
                    @if(session('success'))
                        <div class="alert alert-success mb-4">
                            {{ session('success') ?: $labels['success'] }}
                        </div>
                    @endif

                    <form
                        class="form-contact contact_form"
                        action="{{ route('contact.store') }}"
                        method="POST"
                        id="contactForm"
                    >
                        @csrf

                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <textarea
                                        class="form-control w-100"
                                        name="message"
                                        id="message"
                                        cols="30"
                                        rows="9"
                                        placeholder="{{ $labels['message_placeholder'] }}"
                                        required
                                    >{{ old('message') }}</textarea>
                                    @error('message')
                                        <small class="text-danger d-block mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="form-group">
                                    <input
                                        class="form-control"
                                        name="name"
                                        id="name"
                                        type="text"
                                        value="{{ old('name') }}"
                                        placeholder="{{ $labels['name'] }}"
                                        required
                                    >
                                    @error('name')
                                        <small class="text-danger d-block mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="form-group">
                                    <input
                                        class="form-control"
                                        name="email"
                                        id="email"
                                        type="email"
                                        value="{{ old('email') }}"
                                        placeholder="{{ $labels['email_placeholder'] }}"
                                        required
                                    >
                                    @error('email')
                                        <small class="text-danger d-block mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="form-group">
                                    <input
                                        class="form-control"
                                        name="phone"
                                        id="phone"
                                        type="text"
                                        value="{{ old('phone') }}"
                                        placeholder="{{ $labels['phone'] }}"
                                    >
                                    @error('phone')
                                        <small class="text-danger d-block mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="form-group">
                                    <input
                                        class="form-control"
                                        name="subject"
                                        id="subject"
                                        type="text"
                                        value="{{ old('subject') }}"
                                        placeholder="{{ $labels['subject_placeholder'] }}"
                                    >
                                    @error('subject')
                                        <small class="text-danger d-block mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-3">
                            <button type="submit" class="button button-contactForm boxed-btn">
                                {{ $labels['submit'] }}
                            </button>
                        </div>
                    </form>
                </div>

                <div class="col-lg-3 offset-lg-1">
                    @if(!empty($settings?->contact_address))
                        <div class="media contact-info">
                            <span class="contact-info__icon">
                                <i class="ti-home"></i>
                            </span>
                            <div class="media-body">
                                <h3>{{ $settings->contact_address }}</h3>
                                @if(!empty($settings?->google_maps_url))
                                    <p>
                                        <a href="{{ $settings->google_maps_url }}" target="_blank" rel="noopener noreferrer">
                                            {{ $labels['maps'] }}
                                        </a>
                                    </p>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if(!empty($settings?->contact_phone))
                        <div class="media contact-info">
                            <span class="contact-info__icon">
                                <i class="ti-tablet"></i>
                            </span>
                            <div class="media-body">
                                <h3>
                                    <a href="tel:{{ preg_replace('/\s+/', '', $settings->contact_phone) }}">
                                        {{ $settings->contact_phone }}
                                    </a>
                                </h3>
                                <p>{{ $labels['phone_help'] }}</p>
                            </div>
                        </div>
                    @endif

                    @if(!empty($settings?->contact_email))
                        <div class="media contact-info">
                            <span class="contact-info__icon">
                                <i class="ti-email"></i>
                            </span>
                            <div class="media-body">
                                <h3>
                                    <a href="mailto:{{ $settings->contact_email }}">
                                        {{ $settings->contact_email }}
                                    </a>
                                </h3>
                                <p>{{ $labels['email_help'] }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection