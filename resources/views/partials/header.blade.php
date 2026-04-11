@php
    $locale = app()->getLocale();
    $isHome = request()->routeIs('home');

    $labels = match ($locale) {
        'en' => [
            'home' => 'Home',
            'about' => 'Our Story',
            'story' => 'About Us',
            'host_story' => 'About Host',
            'rooms' => 'Rooms & Suites',
            'experiences' => 'Experiences',
            'reservation' => 'Reserve',
            'gallery' => 'Gallery',
            'contact' => 'Contact',
            'language' => 'Language',
            'menu' => 'Menu',
            'close' => 'Close',
            'theme' => 'Theme',
            'browse' => 'Browse',
        ],
        'ar' => [
            'home' => 'الرئيسية',
            'about' => 'قصتنا',
            'story' => 'من نحن',
            'host_story' => 'عن المضيف',
            'rooms' => 'الغرف',
            'experiences' => 'التجارب',
            'reservation' => 'احجز',
            'gallery' => 'المعرض',
            'contact' => 'اتصل بنا',
            'language' => 'اللغة',
            'menu' => 'القائمة',
            'close' => 'إغلاق',
            'theme' => 'المظهر',
            'browse' => 'تصفح',
        ],
        default => [
            'home' => 'Accueil',
            'about' => 'Notre histoire',
            'story' => 'À propos de nous',
            'host_story' => 'À propos de l’hôte',
            'rooms' => 'Chambres & Suites',
            'experiences' => 'Expériences',
            'reservation' => 'Réserver',
            'gallery' => 'Galerie',
            'contact' => 'Contact',
            'language' => 'Langue',
            'menu' => 'Menu',
            'close' => 'Fermer',
            'theme' => 'Thème',
            'browse' => 'Navigation',
        ],
    };

    $switchLocales = [
        'en' => ['label' => 'English', 'short' => 'EN', 'flag' => 'gb'],
        'fr' => ['label' => 'Francais', 'short' => 'FR', 'flag' => 'fr'],
        'ar' => ['label' => 'Arabic', 'short' => 'عربي', 'flag' => 'ma'],
    ];

    $siteName = $settings?->site_name ?? 'Riad Belgika';
    $defaultLogo = 'img/Logo.png';
    $logo = $settings?->logo ?? $defaultLogo;
    $navbarLinks = collect($settings?->navbar_links)->filter(fn ($link) => filled($link['label'] ?? null) && filled($link['url'] ?? null))->values();
    $currentRoute = request()->route()?->getName();
    $homeAnchor = fn ($anchor) => route('home') . '#' . $anchor;
    $resolveAssetUrl = function (?string $path) use ($defaultLogo): ?string {
        if (blank($path)) {
            $path = $defaultLogo;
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

        if ($normalizedPath !== $defaultLogo && file_exists(public_path($defaultLogo))) {
            return asset($defaultLogo);
        }

        return asset($normalizedPath);
    };
    $logoUrl = $resolveAssetUrl($logo);
    $isActiveLink = function (string $url) use ($currentRoute) {
        if ($url === '/' || $url === route('home')) {
            return $currentRoute === 'home';
        }

        if (str_starts_with($url, '#')) {
            return false;
        }

        $normalizedUrl = trim(parse_url($url, PHP_URL_PATH) ?? $url, '/');

        return $normalizedUrl !== '' && request()->is($normalizedUrl) ;
    };
@endphp

<header class="rb-header {{ $isHome ? 'rb-header--overlay' : 'rb-header--solid' }}">
    <div class="rb-header__shell">
        <a href="{{ route('home') }}" class="rb-header__brand" aria-label="{{ $siteName }}">
            @if(!empty($logoUrl))
                <img src="{{ $logoUrl }}" alt="{{ $siteName }}" class="rb-header__logo">
            @else
                <span class="rb-header__logo-fallback">{{ strtoupper($siteName) }}</span>
            @endif
        </a>

        <nav class="rb-header__nav">
            <ul id="navigation">
                @forelse($navbarLinks as $item)
                    <li>
                        <a class="rb-header__nav-link {{ $isActiveLink($item['url']) ? 'active' : '' }}" href="{{ $item['url'] }}">
                            {{ $item['label'] }}
                        </a>
                    </li>
                @empty
                    <li>
                        <a class="rb-header__nav-link {{ $currentRoute === 'home' ? 'active' : '' }}" href="{{ $homeAnchor('home') }}">{{ $labels['home'] }}</a>
                    </li>
                    <li class="rb-header__nav-item rb-header__nav-item--has-submenu">
                        <a class="rb-header__nav-link {{ str_starts_with((string) $currentRoute, 'about.') ? 'active' : '' }}" href="{{ $homeAnchor('about') }}">
                            <span>{{ $labels['about'] }}</span>
                            <i class="ti-angle-down" aria-hidden="true"></i>
                        </a>
                        <ul class="submenu">
                            <li class="rb-header__submenu-label">{{ $labels['browse'] }}</li>
                            <li><a href="{{ route('about.story') }}">{{ $labels['story'] }}</a></li>
                            <li><a href="{{ route('about.host-story') }}">{{ $labels['host_story'] }}</a></li>
                        </ul>
                    </li>
                    <li>
                        <a class="rb-header__nav-link {{ str_starts_with((string) $currentRoute, 'rooms.') ? 'active' : '' }}" href="{{ route('rooms.index') }}">{{ $labels['rooms'] }}</a>
                    </li>
                    <li>
                        <a class="rb-header__nav-link {{ str_starts_with((string) $currentRoute, 'experience.') ? 'active' : '' }}" href="{{ $homeAnchor('experiences') }}">{{ $labels['experiences'] }}</a>
                    </li>
                    <li>
                        <a class="rb-header__nav-link" href="{{ $homeAnchor('gallery') }}">{{ $labels['gallery'] }}</a>
                    </li>
                    <li>
                        <a class="rb-header__nav-link {{ str_starts_with((string) $currentRoute, 'contact.') ? 'active' : '' }}" href="{{ $homeAnchor('contact') }}">{{ $labels['contact'] }}</a>
                    </li>
                @endforelse
            </ul>
        </nav>

        <div class="rb-header__meta">
            <button
                type="button"
                class="rb-theme-toggle"
                data-rb-theme-toggle
                aria-label="{{ $labels['theme'] }}"
                title="{{ $labels['theme'] }}"
            >
                <span class="rb-theme-toggle__icon rb-theme-toggle__icon--sun" aria-hidden="true">
                    <i class="fa fa-sun-o"></i>
                </span>
                <span class="rb-theme-toggle__icon rb-theme-toggle__icon--moon" aria-hidden="true">
                    <i class="fa fa-moon-o"></i>
                </span>
            </button>

            <div class="rb-header__socials">
                @if(!empty($settings?->facebook_url))
                    <a href="{{ $settings->facebook_url }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                        <i class="fa fa-facebook"></i>
                    </a>
                @endif

                @if(!empty($settings?->instagram_url))
                    <a href="{{ $settings->instagram_url }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                        <i class="fa fa-instagram"></i>
                    </a>
                @endif
            </div>

            <div class="rb-header__locale" aria-label="{{ $labels['language'] }}">
                @foreach($switchLocales as $switchLocale => $switchData)
                    <a
                        href="{{ route('locale.switch', $switchLocale) }}"
                        class="{{ $locale === $switchLocale ? 'is-active' : '' }}"
                        aria-label="{{ $switchData['label'] }}"
                        title="{{ $switchData['label'] }}"
                    >
                        <span class="rb-header__locale-label">{{ $switchData['short'] }}</span>
                        <span class="fi fi-{{ $switchData['flag'] }}" aria-hidden="true"></span>
                    </a>
                @endforeach
            </div>

            <button type="button" class="rb-header__mobile-toggle" data-rb-mobile-open aria-label="{{ $labels['menu'] }}">
                <i class="fa fa-bars"></i>
                {{ $labels['menu'] }}
            </button>
        </div>
    </div>
</header>

<div class="rb-header__mobile-panel" data-rb-mobile-panel>
    <div class="rb-header__mobile-dialog" role="dialog" aria-modal="true" aria-label="{{ $labels['menu'] }}">
        <div class="rb-header__mobile-top">
            <a href="{{ route('home') }}" class="rb-header__mobile-brand" aria-label="{{ $siteName }}">
                @if(!empty($logoUrl))
                    <img src="{{ $logoUrl }}" alt="{{ $siteName }}" class="rb-header__mobile-logo">
                @else
                    <span>{{ $siteName }}</span>
                @endif
            </a>
            <button type="button" class="rb-header__mobile-close" data-rb-mobile-close aria-label="{{ $labels['close'] }}">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <ul class="rb-header__mobile-list">
            @forelse($navbarLinks as $item)
                <li>
                    <a class="rb-header__mobile-link {{ $isActiveLink($item['url']) ? 'active' : '' }}" href="{{ $item['url'] }}">
                        {{ $item['label'] }}
                    </a>
                </li>
            @empty
                <li><a class="rb-header__mobile-link {{ $currentRoute === 'home' ? 'active' : '' }}" href="{{ $homeAnchor('home') }}">{{ $labels['home'] }}</a></li>
                <li>
                    <div class="rb-header__mobile-parent">{{ $labels['about'] }} <i class="ti-angle-down"></i></div>
                    <ul class="rb-header__mobile-submenu">
                        <li><a href="{{ $homeAnchor('about') }}">{{ $labels['about'] }}</a></li>
                        <li><a href="{{ route('about.story') }}">{{ $labels['story'] }}</a></li>
                        <li><a href="{{ route('about.host-story') }}">{{ $labels['host_story'] }}</a></li>
                    </ul>
                </li>
                <li><a class="rb-header__mobile-link {{ str_starts_with((string) $currentRoute, 'rooms.') ? 'active' : '' }}" href="{{ route('rooms.index') }}">{{ $labels['rooms'] }}</a></li>
                <li><a class="rb-header__mobile-link {{ str_starts_with((string) $currentRoute, 'experience.') ? 'active' : '' }}" href="{{ $homeAnchor('experiences') }}">{{ $labels['experiences'] }}</a></li>
                <li><a class="rb-header__mobile-link" href="{{ $homeAnchor('gallery') }}">{{ $labels['gallery'] }}</a></li>
                <li><a class="rb-header__mobile-link {{ str_starts_with((string) $currentRoute, 'contact.') ? 'active' : '' }}" href="{{ $homeAnchor('contact') }}">{{ $labels['contact'] }}</a></li>
            @endforelse
        </ul>

        <div class="rb-header__mobile-foot">
            <button
                type="button"
                class="rb-theme-toggle rb-theme-toggle--mobile"
                data-rb-theme-toggle
                aria-label="{{ $labels['theme'] }}"
                title="{{ $labels['theme'] }}"
            >
                <span class="rb-theme-toggle__icon rb-theme-toggle__icon--sun" aria-hidden="true">
                    <i class="fa fa-sun-o"></i>
                </span>
                <span class="rb-theme-toggle__icon rb-theme-toggle__icon--moon" aria-hidden="true">
                    <i class="fa fa-moon-o"></i>
                </span>
            </button>

            <div class="rb-header__mobile-socials">
                @if(!empty($settings?->facebook_url))
                    <a href="{{ $settings->facebook_url }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fa fa-facebook"></i></a>
                @endif
                @if(!empty($settings?->instagram_url))
                    <a href="{{ $settings->instagram_url }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fa fa-instagram"></i></a>
                @endif
            </div>

            <div class="rb-header__locale">
                @foreach($switchLocales as $switchLocale => $switchData)
                    <a
                        href="{{ route('locale.switch', $switchLocale) }}"
                        class="{{ $locale === $switchLocale ? 'is-active' : '' }}"
                        aria-label="{{ $switchData['label'] }}"
                        title="{{ $switchData['label'] }}"
                    >
                        <span class="rb-header__locale-label">{{ $switchData['short'] }}</span>
                        <span class="fi fi-{{ $switchData['flag'] }}" aria-hidden="true"></span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
