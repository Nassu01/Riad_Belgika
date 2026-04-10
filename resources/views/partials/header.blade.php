@php
    $locale = app()->getLocale();
    $isEnglish = $locale === 'en';
    $isArabic = $locale === 'ar';
    $isHome = request()->routeIs('home');

    $labels = match ($locale) {
        'en' => [
            'home' => 'Home',
            'about' => 'About',
            'story' => 'Our Story',
            'host_story' => 'Host Story',
            'rooms' => 'Rooms',
            'experiences' => 'Experiences',
            'reservation' => 'Reserve',
            'contact' => 'Contact',
            'language' => 'Language',
            'menu' => 'Menu',
            'close' => 'Close',
            'theme' => 'Theme',
        ],
        'ar' => [
            'home' => 'الرئيسية',
            'about' => 'من نحن',
            'story' => 'قصتنا',
            'host_story' => 'قصة المضيف',
            'rooms' => 'الغرف',
            'experiences' => 'التجارب',
            'reservation' => 'احجز',
            'contact' => 'اتصل بنا',
            'language' => 'اللغة',
            'menu' => 'القائمة',
            'close' => 'إغلاق',
            'theme' => 'المظهر',
        ],
        default => [
            'home' => 'Accueil',
            'about' => 'À propos',
            'story' => 'Notre histoire',
            'host_story' => 'Histoire de l’hôte',
            'rooms' => 'Chambres',
            'experiences' => 'Expériences',
            'reservation' => 'Réserver',
            'contact' => 'Contact',
            'language' => 'Langue',
            'menu' => 'Menu',
            'close' => 'Fermer',
            'theme' => 'Thème',
        ],
    };

    $switchLocales = [
        'fr' => ['label' => 'Francais', 'flag' => 'fr'],
        'en' => ['label' => 'English', 'flag' => 'gb'],
        'ar' => ['label' => 'Arabic', 'flag' => 'ma'],
    ];

    $siteName = $settings?->site_name ?? 'Riad Belgika';
    $logo = $settings?->logo ?? null;
    $navbarLinks = collect($settings?->navbar_links)->filter(fn ($link) => filled($link['label'] ?? null) && filled($link['url'] ?? null))->values();
    $currentRoute = request()->route()?->getName();
    $homeAnchor = fn ($anchor) => route('home') . '#' . $anchor;
    $resolveAssetUrl = function (?string $path): ?string {
        if (blank($path)) {
            return null;
        }

        if (filter_var($path, FILTER_VALIDATE_URL)) {
            return $path;
        }

        $normalizedPath = ltrim($path, '/');

        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($normalizedPath)) {
            return \Illuminate\Support\Facades\Storage::disk('public')->url($normalizedPath);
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
                <span class="rb-header__logo-fallback">RB</span>
            @endif
        </a>

        <nav class="rb-header__nav">
            <ul id="navigation">
                @forelse($navbarLinks as $item)
                    <li>
                        <a class="{{ $isActiveLink($item['url']) ? 'active' : '' }}" href="{{ $item['url'] }}">
                            {{ $item['label'] }}
                        </a>
                    </li>
                @empty
                    <li>
                        <a class="{{ $currentRoute === 'home' ? 'active' : '' }}" href="{{ $homeAnchor('home') }}">{{ $labels['home'] }}</a>
                    </li>
                    <li>
                        <a class="{{ str_starts_with((string) $currentRoute, 'about.') ? 'active' : '' }}" href="{{ $homeAnchor('about') }}">
                            {{ $labels['about'] }}
                            <i class="ti-angle-down"></i>
                        </a>
                        <ul class="submenu">
                            <li><a href="{{ route('about.story') }}">{{ $labels['story'] }}</a></li>
                            <li><a href="{{ route('about.host-story') }}">{{ $labels['host_story'] }}</a></li>
                        </ul>
                    </li>
                    <li>
                        <a class="{{ str_starts_with((string) $currentRoute, 'rooms.') ? 'active' : '' }}" href="{{ route('rooms.index') }}">{{ $labels['rooms'] }}</a>
                    </li>
                    <li>
                        <a class="{{ str_starts_with((string) $currentRoute, 'experience.') ? 'active' : '' }}" href="{{ $homeAnchor('experiences') }}">{{ $labels['experiences'] }}</a>
                    </li>
                    <li>
                        <a class="{{ str_starts_with((string) $currentRoute, 'reservation.') ? 'active' : '' }}" href="{{ route('reservation.index') }}">{{ $labels['reservation'] }}</a>
                    </li>
                    <li>
                        <a class="{{ str_starts_with((string) $currentRoute, 'contact.') ? 'active' : '' }}" href="{{ $homeAnchor('contact') }}">{{ $labels['contact'] }}</a>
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
            <a href="{{ route('home') }}" class="rb-header__mobile-brand">{{ $siteName }}</a>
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
                <li><a class="rb-header__mobile-link {{ str_starts_with((string) $currentRoute, 'reservation.') ? 'active' : '' }}" href="{{ route('reservation.index') }}">{{ $labels['reservation'] }}</a></li>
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
                        <span class="fi fi-{{ $switchData['flag'] }}" aria-hidden="true"></span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
