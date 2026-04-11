@php
    $settings = $settings ?? null;
    $pageTitle = trim($__env->yieldContent('title', $settings?->site_name ?? 'Riad Belgika'));
    $metaDescription = trim($__env->yieldContent('meta_description', 'Riad Belgika'));
    $bodyClass = trim($__env->yieldContent('body_class', ''));
    $resolveAssetUrl = function (?string $path, ?string $fallback = null): ?string {
        if (blank($path)) {
            $path = $fallback;
        }

        if (blank($path)) {
            return null;
        }

        if (filter_var($path, FILTER_VALIDATE_URL)) {
            return $path;
        }

        $normalizedPath = ltrim($path, '/');
        $candidatePaths = [$normalizedPath];

        if (pathinfo($normalizedPath, PATHINFO_EXTENSION) === '') {
            foreach (['.png', '.jpg', '.jpeg', '.webp', '.svg'] as $extension) {
                $candidatePaths[] = $normalizedPath . $extension;
            }
        }

        foreach ($candidatePaths as $candidatePath) {
            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($candidatePath)) {
                return \Illuminate\Support\Facades\Storage::disk('public')->url($candidatePath);
            }

            if (file_exists(public_path($candidatePath))) {
                return asset($candidatePath);
            }
        }

        $fallbackPath = ltrim((string) $fallback, '/');

        if ($fallbackPath !== '' && $normalizedPath !== $fallbackPath && file_exists(public_path($fallbackPath))) {
            return asset($fallbackPath);
        }

        return asset($normalizedPath);
    };
@endphp

<!doctype html>
<html
    class="no-js"
    lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}"
>
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta http-equiv="content-type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Noto+Sans+Arabic:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,300;0,400;0,500;1,300;1,400&display=swap"
        rel="stylesheet"
    >
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/css/flag-icons.min.css"
    >

    <link
        rel="shortcut icon"
        type="image/x-icon"
        href="{{ asset('img/Logo.png') }}"
    >

    <link rel="stylesheet" href="{{ asset('template/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template/css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('template/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template/css/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('template/css/nice-select.css') }}">
    <link rel="stylesheet" href="{{ asset('template/css/flaticon.css') }}">
    <link rel="stylesheet" href="{{ asset('template/css/gijgo.css') }}">
    <link rel="stylesheet" href="{{ asset('template/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('template/css/slicknav.css') }}">
    <link rel="stylesheet" href="{{ asset('template/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('template/css/riad-belgika-custom.css') }}">

    <script>
        (function () {
            var storedTheme = null;

            try {
                storedTheme = localStorage.getItem('rb-theme');
            } catch (error) {
                storedTheme = null;
            }

            var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            var theme = storedTheme || (prefersDark ? 'dark' : 'light');

            document.documentElement.setAttribute('data-theme', theme);
        })();
    </script>

    @stack('styles')
</head>
<body class="{{ $bodyClass }}">
    @include('partials.header')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    <script src="{{ asset('template/js/vendor/modernizr-3.5.0.min.js') }}"></script>
    <script src="{{ asset('template/js/vendor/jquery-1.12.4.min.js') }}"></script>
    <script src="{{ asset('template/js/popper.min.js') }}"></script>
    <script src="{{ asset('template/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('template/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('template/js/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('template/js/ajax-form.js') }}"></script>
    <script src="{{ asset('template/js/waypoints.min.js') }}"></script>
    <script src="{{ asset('template/js/jquery.counterup.min.js') }}"></script>
    <script src="{{ asset('template/js/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('template/js/scrollIt.js') }}"></script>
    <script src="{{ asset('template/js/jquery.scrollUp.min.js') }}"></script>
    <script src="{{ asset('template/js/wow.min.js') }}"></script>
    <script src="{{ asset('template/js/nice-select.min.js') }}"></script>
    <script src="{{ asset('template/js/jquery.slicknav.min.js') }}"></script>
    <script src="{{ asset('template/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('template/js/plugins.js') }}"></script>
    <script src="{{ asset('template/js/gijgo.min.js') }}"></script>
    <script src="{{ asset('template/js/contact.js') }}"></script>
    <script src="{{ asset('template/js/jquery.ajaxchimp.min.js') }}"></script>
    <script src="{{ asset('template/js/jquery.form.js') }}"></script>
    <script src="{{ asset('template/js/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('template/js/mail-script.js') }}"></script>
    <script src="{{ asset('template/js/main.js') }}"></script>
    <script src="{{ asset('template/js/riad-belgika-custom.js') }}"></script>

    <script>
        if ($('#datepicker').length) {
            $('#datepicker').datepicker({
                iconsLibrary: 'fontawesome',
                icons: {
                    rightIcon: '<span class="fa fa-caret-down"></span>'
                }
            });
        }

        if ($('#datepicker2').length) {
            $('#datepicker2').datepicker({
                iconsLibrary: 'fontawesome',
                icons: {
                    rightIcon: '<span class="fa fa-caret-down"></span>'
                }
            });
        }
    </script>

    @stack('scripts')
</body>
</html>
