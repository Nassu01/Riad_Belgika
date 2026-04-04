@extends('layouts.app')

@section('title', data_get($page->meta_title, app()->getLocale()) ?? data_get($page->meta_title, 'fr') ?? data_get($page->meta_title, 'en') ?? 'Our Story')
@section('meta_description', data_get($page->meta_description, app()->getLocale()) ?? data_get($page->meta_description, 'fr') ?? data_get($page->meta_description, 'en') ?? 'Our Story')

@section('body_class', 'page-story')

@section('content')
    @include('partials.about-story-section', [
        'page' => $page,
        'image' => asset('template/img/about/about_1.png'),
        'variant' => 'riad',
    ])
@endsection
