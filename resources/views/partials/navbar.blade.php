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
            'reservation' => 'Reserve',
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
            'reservation' => 'Réserver',
            'contact' => 'Contact',
            'lang' => 'FR',
        ];

    $siteName = $settings?->site_name ?? 'Riad Belgika';
    $logo = $settings?->logo ?? null;
@endphp

<header class="site-header" id="siteHeader">
    <div class="site-header__inner">
        <a href="{{ url('/') }}" class="site-logo" aria-label="{{ $siteName }}">
            @if(!empty($logo))
                <img src="{{ asset($logo) }}" alt="{{ $siteName }}">
            @else
                <span class="site-logo__fallback">RB</span>
            @endif
        </a>

        <button
            class="site-toggle"
            id="siteToggle"
            type="button"
            aria-label="{{ $isEnglish ? 'Open menu' : 'Ouvrir le menu' }}"
            aria-controls="siteMenu"
            aria-expanded="false"
        >
            <span></span>
            <span></span>
            <span></span>
        </button>

        <div class="site-menu" id="siteMenu">
            <nav class="site-nav" aria-label="{{ $isEnglish ? 'Main navigation' : 'Navigation principale' }}">
                <ul class="site-nav__list">
                    <li>
                        <a href="{{ url('/') }}">{{ $labels['home'] }}</a>
                    </li>

                    <li class="has-dropdown">
                        <button class="dropdown-toggle" type="button" aria-expanded="false">
                            <span>{{ $labels['about'] }}</span>
                            <span class="dropdown-caret" aria-hidden="true"></span>
                        </button>

                        <ul class="dropdown-menu">
                            <li>
                                <a href="{{ url('/about/story') }}">{{ $labels['story'] }}</a>
                            </li>
                            <li>
                                <a href="{{ url('/about/host-story') }}">{{ $labels['host_story'] }}</a>
                            </li>
                        </ul>
                    </li>

                    <li>
                        <a href="{{ url('/rooms') }}">{{ $labels['rooms'] }}</a>
                    </li>

                    <li>
                        <a href="{{ url('/experience') }}">{{ $labels['experiences'] }}</a>
                    </li>

                    <li>
                        <a href="{{ url('/reservation') }}">{{ $labels['reservation'] }}</a>
                    </li>

                    <li>
                        <a href="{{ url('/contact') }}">{{ $labels['contact'] }}</a>
                    </li>
                </ul>
            </nav>

            <a href="#" class="site-lang" aria-label="{{ $isEnglish ? 'Language' : 'Langue' }}">
                <span class="site-lang__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="M3 12h18"></path>
                        <path d="M12 3a15 15 0 0 1 0 18"></path>
                        <path d="M12 3a15 15 0 0 0 0 18"></path>
                    </svg>
                </span>
                <span>{{ $labels['lang'] }}</span>
            </a>
        </div>
    </div>
</header>