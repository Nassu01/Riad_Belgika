@php
    $isEnglish = app()->getLocale() === 'en';

    $labels = $isEnglish
        ? [
            'home' => 'Home',
            'about' => 'About',
            'story' => 'Story',
            'host_story' => "Host's Story",
            'rooms' => 'Rooms',
            'experiences' => 'Experiences',
            'reservation' => 'Reservation',
            'contact' => 'Contact',
            'lang' => 'EN',
        ]
        : [
            'home' => 'Accueil',
            'about' => 'À propos',
            'story' => 'Notre histoire',
            'host_story' => "Histoire de l’hôte",
            'rooms' => 'Chambres',
            'experiences' => 'Expériences',
            'reservation' => 'Réservation',
            'contact' => 'Contact',
            'lang' => 'FR',
        ];

    $siteName = $settings?->site_name ?? 'Riad Belgika';
@endphp

<nav class="navbar" id="site-navbar">
    <div class="container navbar-inner">
        <a href="{{ url('/') }}" class="navbar-brand" aria-label="{{ $siteName }}">
            <span class="navbar-monogram">RB</span>
        </a>

        <button
            class="navbar-toggle"
            id="navbar-toggle"
            type="button"
            aria-label="Ouvrir le menu"
            aria-controls="navbar-menu"
            aria-expanded="false"
        >
            <span></span>
            <span></span>
            <span></span>
        </button>

        <div class="navbar-menu" id="navbar-menu">
            <ul class="navbar-links">
                <li><a href="{{ url('/') }}">{{ $labels['home'] }}</a></li>

                <li class="has-dropdown">
                    <button class="dropdown-toggle" type="button" aria-expanded="false">
                        {{ $labels['about'] }}
                        <span class="dropdown-caret"></span>
                    </button>

                    <div class="dropdown-menu">
                        <a href="{{ url('/about/story') }}">{{ $labels['story'] }}</a>
                        <a href="{{ url('/about/host-story') }}">{{ $labels['host_story'] }}</a>
                    </div>
                </li>

                <li><a href="{{ url('/rooms') }}">{{ $labels['rooms'] }}</a></li>
                <li><a href="{{ url('/experience') }}">{{ $labels['experiences'] }}</a></li>
                <li><a href="{{ url('/reservation') }}">{{ $labels['reservation'] }}</a></li>
                <li><a href="{{ url('/contact') }}">{{ $labels['contact'] }}</a></li>
            </ul>

            <div class="navbar-side">
                <span class="navbar-lang">{{ $labels['lang'] }}</span>
            </div>
        </div>
    </div>
</nav>
