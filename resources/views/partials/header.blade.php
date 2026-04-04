@php
    $locale = app()->getLocale();
    $isEnglish = $locale === 'en';

    $labels = $isEnglish
        ? [
            'home' => 'Home',
            'about' => 'About',
            'story' => 'Our Story',
            'host_story' => "Host Story",
            'rooms' => 'Rooms',
            'experiences' => 'Experiences',
            'reservation' => 'Reservation',
            'contact' => 'Contact',
            'book_now' => 'Book a Room',
            'menu' => 'Menu',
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
            'book_now' => 'Réserver',
            'menu' => 'Menu',
        ];

    $siteName = $settings?->site_name ?? 'Riad Belgika';
    $logo = $settings?->logo ?? null;

    $currentRoute = request()->route()?->getName();
@endphp

<header>
    <div class="header-area">
        <div id="sticky-header" class="main-header-area">
            <div class="container-fluid p-0">
                <div class="row align-items-center no-gutters">
                    <div class="col-xl-5 col-lg-6">
                        <div class="main-menu d-none d-lg-block">
                            <nav>
                                <ul id="navigation">
                                    <li>
                                        <a
                                            class="{{ $currentRoute === 'home' ? 'active' : '' }}"
                                            href="{{ route('home') }}"
                                        >
                                            {{ $labels['home'] }}
                                        </a>
                                    </li>

                                    <li>
                                        <a
                                            class="{{ str_starts_with((string) $currentRoute, 'rooms.') ? 'active' : '' }}"
                                            href="{{ route('rooms.index') }}"
                                        >
                                            {{ $labels['rooms'] }}
                                        </a>
                                    </li>

                                    <li>
                                        <a
                                            class="{{ str_starts_with((string) $currentRoute, 'about.') ? 'active' : '' }}"
                                            href="#"
                                        >
                                            {{ $labels['about'] }}
                                            <i class="ti-angle-down"></i>
                                        </a>
                                        <ul class="submenu">
                                            <li>
                                                <a href="{{ route('about.story') }}">
                                                    {{ $labels['story'] }}
                                                </a>
                                            </li>
                                            <li>
                                                <a href="{{ route('about.host-story') }}">
                                                    {{ $labels['host_story'] }}
                                                </a>
                                            </li>
                                        </ul>
                                    </li>

                                    <li>
                                        <a
                                            class="{{ str_starts_with((string) $currentRoute, 'experience.') ? 'active' : '' }}"
                                            href="{{ route('experience.index') }}"
                                        >
                                            {{ $labels['experiences'] }}
                                        </a>
                                    </li>

                                    <li>
                                        <a
                                            class="{{ str_starts_with((string) $currentRoute, 'reservation.') ? 'active' : '' }}"
                                            href="{{ route('reservation.index') }}"
                                        >
                                            {{ $labels['reservation'] }}
                                        </a>
                                    </li>

                                    <li>
                                        <a
                                            class="{{ str_starts_with((string) $currentRoute, 'contact.') ? 'active' : '' }}"
                                            href="{{ route('contact.index') }}"
                                        >
                                            {{ $labels['contact'] }}
                                        </a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>

                    <div class="col-xl-2 col-lg-2">
                        <div class="logo-img text-center">
                            <a href="{{ route('home') }}" aria-label="{{ $siteName }}">
                                @if(!empty($logo))
                                    <img src="{{ asset($logo) }}" alt="{{ $siteName }}">
                                @else
                                    <span
                                        style="color: #fff; font-size: 28px; font-weight: 700; letter-spacing: 2px;"
                                    >
                                        RB
                                    </span>
                                @endif
                            </a>
                        </div>
                    </div>

                    <div class="col-xl-5 col-lg-4 d-none d-lg-block">
                        <div class="book_room">
                            <div class="socail_links">
                                <ul>
                                    @if(!empty($settings?->facebook_url))
                                        <li>
                                            <a href="{{ $settings->facebook_url }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                                                <i class="fa fa-facebook-square"></i>
                                            </a>
                                        </li>
                                    @endif

                                    @if(!empty($settings?->instagram_url))
                                        <li>
                                            <a href="{{ $settings->instagram_url }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                                                <i class="fa fa-instagram"></i>
                                            </a>
                                        </li>
                                    @endif
                                </ul>
                            </div>

                            <div class="book_btn d-none d-lg-block">
                                <a href="{{ route('reservation.index') }}">
                                    {{ $labels['book_now'] }}
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="mobile_menu d-block d-lg-none"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>