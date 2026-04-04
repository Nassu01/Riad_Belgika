@php
    $settings = $settings ?? null;
    $pageTitle = trim($__env->yieldContent('title', $settings?->site_name ?? 'Riad Belgika'));
    $metaDescription = trim($__env->yieldContent('meta_description', 'Riad Belgika'));
    $bodyClass = trim($__env->yieldContent('body_class', ''));
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">

    @if(!empty($settings?->favicon))
        <link rel="icon" href="{{ asset($settings->favicon) }}">
    @endif

    @vite([
        'resources/css/riad-belgika.css',
        'resources/css/riad-belgika-responsive.css',
        'resources/js/riad-belgika.js'
    ])

    @stack('styles')
</head>
<body class="{{ $bodyClass }}">
    @include('partials.navbar')

    <main class="site-main">
        @yield('content')
    </main>

    @includeIf('partials.footer')

    @stack('scripts')
</body>
</html>