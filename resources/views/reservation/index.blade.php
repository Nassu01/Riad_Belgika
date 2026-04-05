@extends('layouts.app')

@php
    $isEnglish = app()->getLocale() === 'en';

    $labels = $isEnglish
        ? [
            'title' => ($settings?->site_name ?? 'Riad Belgika') . ' | Reservation',
            'description' => 'Reserve your stay via WhatsApp, Booking.com, Airbnb, or send a reservation request.',
            'heading' => 'Reserve Your Stay',
            'intro' => 'Book directly or contact us instantly via WhatsApp for a personalized experience.',
            'query' => 'For reservation or query?',
            'or' => 'OR',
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
            'heading' => 'Réservez Votre Séjour',
            'intro' => 'Réservez directement ou contactez-nous instantanément via WhatsApp pour une expérience personnalisée.',
            'query' => 'Pour une réservation ou une demande ?',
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
    <x-reservation-section :settings="$settings" heading-tag="h1" />
@endsection
