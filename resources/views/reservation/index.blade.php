@extends('layouts.app')

@php
    $isEnglish = app()->getLocale() === 'en';

    $labels = $isEnglish
        ? [
            'title' => ($settings?->site_name ?? 'Riad Belgika') . ' | Reservation',
            'description' => 'Reserve your stay via WhatsApp, Booking.com, Airbnb, or send a reservation request.',
            'heading' => 'Reservation',
            'intro' => 'Book directly through our partners or send us your reservation request using the form below.',
            'query' => 'For reservation or query?',
            'subject' => 'Reservation request',
            'name' => 'Full Name',
            'email' => 'Email Address',
            'phone' => 'Phone Number',
            'message' => 'Message',
            'message_placeholder' => 'Tell us your dates, number of guests, preferred room, and any special request.',
            'submit' => 'Send Reservation Request',
            'success' => 'Your message has been sent successfully.',
        ]
        : [
            'title' => ($settings?->site_name ?? 'Riad Belgika') . ' | Réservation',
            'description' => 'Réservez votre séjour via WhatsApp, Booking.com, Airbnb, ou envoyez une demande de réservation.',
            'heading' => 'Réservation',
            'intro' => 'Réservez directement via nos partenaires ou envoyez-nous votre demande de réservation avec le formulaire ci-dessous.',
            'query' => 'Pour une réservation ou une demande ?',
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
    <div class="forQuery">
        <div class="container">
            <div class="row">
                <div class="col-xl-10 offset-xl-1 col-md-12">
                    <div class="Query_border">
                        <div class="row align-items-center justify-content-center">
                            <div class="col-xl-6 col-md-6">
                                <div class="Query_text">
                                    <p>{{ $labels['query'] }}</p>
                                </div>
                            </div>

                            <div class="col-xl-6 col-md-6">
                                <div class="phone_num text-md-right">
                                    @if(!empty($settings?->contact_phone))
                                        <a
                                            href="tel:{{ preg_replace('/\s+/', '', $settings->contact_phone) }}"
                                            class="mobile_no"
                                        >
                                            {{ $settings->contact_phone }}
                                        </a>
                                    @elseif(!empty($settings?->contact_email))
                                        <a
                                            href="mailto:{{ $settings->contact_email }}"
                                            class="mobile_no"
                                        >
                                            {{ $settings->contact_email }}
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="container" style="padding-top: 80px; padding-bottom: 80px;">
            <div class="row justify-content-center">
                <div class="col-xl-8 col-lg-10">
                    <div class="section_title text-center mb-60">
                        <h3>{{ $labels['heading'] }}</h3>
                        <p>{{ $labels['intro'] }}</p>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center mb-5">
                <div class="col-xl-10">
                    <x-reservation-buttons />
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-xl-10">
                    @if(session('success'))
                        <div class="alert alert-success mb-4">
                            {{ session('success') ?: $labels['success'] }}
                        </div>
                    @endif

                    <div class="hotel_booking_area position-relative">
                        <div class="container">
                            <div class="hotel_booking_table">
                                <form action="{{ route('contact.store') }}" method="POST">
                                    @csrf

                                    <input type="hidden" name="subject" value="{{ $labels['subject'] }}">

                                    <div class="row align-items-end">
                                        <div class="col-xl-6 col-md-6">
                                            <div class="book_tabel_item">
                                                <div class="form-group">
                                                    <label for="reservation_name" class="text-white mb-2">
                                                        {{ $labels['name'] }}
                                                    </label>
                                                    <input
                                                        type="text"
                                                        id="reservation_name"
                                                        name="name"
                                                        value="{{ old('name') }}"
                                                        class="form-control"
                                                        required
                                                    >
                                                    @error('name')
                                                        <small class="text-danger d-block mt-2">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-xl-6 col-md-6">
                                            <div class="book_tabel_item">
                                                <div class="form-group">
                                                    <label for="reservation_email" class="text-white mb-2">
                                                        {{ $labels['email'] }}
                                                    </label>
                                                    <input
                                                        type="email"
                                                        id="reservation_email"
                                                        name="email"
                                                        value="{{ old('email') }}"
                                                        class="form-control"
                                                        required
                                                    >
                                                    @error('email')
                                                        <small class="text-danger d-block mt-2">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-xl-6 col-md-6">
                                            <div class="book_tabel_item">
                                                <div class="form-group">
                                                    <label for="reservation_phone" class="text-white mb-2">
                                                        {{ $labels['phone'] }}
                                                    </label>
                                                    <input
                                                        type="text"
                                                        id="reservation_phone"
                                                        name="phone"
                                                        value="{{ old('phone') }}"
                                                        class="form-control"
                                                    >
                                                    @error('phone')
                                                        <small class="text-danger d-block mt-2">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-xl-12">
                                            <div class="book_tabel_item">
                                                <div class="form-group">
                                                    <label for="reservation_message" class="text-white mb-2">
                                                        {{ $labels['message'] }}
                                                    </label>
                                                    <textarea
                                                        id="reservation_message"
                                                        name="message"
                                                        rows="6"
                                                        class="form-control"
                                                        placeholder="{{ $labels['message_placeholder'] }}"
                                                        required
                                                    >{{ old('message') }}</textarea>
                                                    @error('message')
                                                        <small class="text-danger d-block mt-2">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-xl-12">
                                            <div class="book_tabel_item text-center mt-3">
                                                <button type="submit" class="boxed-btn3">
                                                    {{ $labels['submit'] }}
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection