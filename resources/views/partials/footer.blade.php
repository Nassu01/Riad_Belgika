@php
    $locale = app()->getLocale();
    $labels = match ($locale) {
        'en' => [
            'address' => 'Address',
            'reservation' => 'Reservation',
            'navigation' => 'Navigation',
            'get_direction' => 'Get Direction',
            'home' => 'Home',
            'rooms' => 'Rooms',
            'about' => 'About',
            'experiences' => 'Experiences',
            'contact' => 'Contact',
            'reservation_page' => 'Reservation',
            'all_rights' => 'All rights reserved',
        ],
        'ar' => [
            'address' => 'العنوان',
            'reservation' => 'الحجز',
            'navigation' => 'التصفح',
            'get_direction' => 'الاتجاهات',
            'home' => 'الرئيسية',
            'rooms' => 'الغرف',
            'about' => 'من نحن',
            'experiences' => 'التجارب',
            'contact' => 'اتصل بنا',
            'reservation_page' => 'الحجز',
            'all_rights' => 'جميع الحقوق محفوظة',
        ],
        default => [
            'address' => 'Adresse',
            'reservation' => 'Réservation',
            'navigation' => 'Navigation',
            'get_direction' => 'Itinéraire',
            'home' => 'Accueil',
            'rooms' => 'Chambres',
            'about' => 'À propos',
            'experiences' => 'Expériences',
            'contact' => 'Contact',
            'reservation_page' => 'Réservation',
            'all_rights' => 'Tous droits réservés',
        ],
    };

    $resolveText = function ($value) use ($locale) {
        if (is_array($value)) {
            return $value[$locale] ?? $value['fr'] ?? $value['en'] ?? reset($value);
        }

        return $value;
    };

    $siteName = $settings?->site_name ?? 'Riad Belgika';
    $defaultLogo = 'img/Logo.png';
    $footerText = $resolveText($settings?->footer_text) ?: ('© ' . date('Y') . ' ' . $siteName . ' - ' . $labels['all_rights']);
    $footerLinks = collect($settings?->footer_links)->filter(fn ($link) => filled($link['label'] ?? null) && filled($link['url'] ?? null))->values();
    $footerLogo = $settings?->footer_logo ?? ($settings?->logo ?? $defaultLogo);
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
    $footerLogoUrl = $resolveAssetUrl($footerLogo);
@endphp

<footer class="footer">
    <div class="footer_top">
        <div class="container">
            <div class="row">
                <div class="col-xl-3 col-md-6 col-lg-3">
                    <div class="footer_widget">
                        <h3 class="footer_title">{{ $labels['address'] }}</h3>
                        @if(!empty($settings?->contact_address))
                            <p class="footer_text">{!! nl2br(e($settings->contact_address)) !!}</p>
                        @endif
                        @if(!empty($settings?->google_maps_url))
                            <a href="{{ $settings->google_maps_url }}" class="line-button" target="_blank" rel="noopener noreferrer">{{ $labels['get_direction'] }}</a>
                        @endif
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 col-lg-3">
                    <div class="footer_widget">
                        <h3 class="footer_title">{{ $labels['reservation'] }}</h3>
                        <p class="footer_text">
                            @if(!empty($settings?->contact_phone))
                                <a href="tel:{{ preg_replace('/\s+/', '', $settings->contact_phone) }}">{{ $settings->contact_phone }}</a><br>
                            @endif
                            @if(!empty($settings?->contact_email))
                                <a href="mailto:{{ $settings->contact_email }}">{{ $settings->contact_email }}</a>
                            @endif
                        </p>
                    </div>
                </div>

                <div class="col-xl-2 col-md-6 col-lg-2">
                    <div class="footer_widget">
                        <h3 class="footer_title">{{ $labels['navigation'] }}</h3>
                        <ul>
                            @forelse($footerLinks as $item)
                                <li><a href="{{ $item['url'] }}">{{ $item['label'] }}</a></li>
                            @empty
                                <li><a href="{{ route('home') }}">{{ $labels['home'] }}</a></li>
                                <li><a href="{{ route('rooms.index') }}">{{ $labels['rooms'] }}</a></li>
                                <li><a href="{{ route('about.story') }}">{{ $labels['about'] }}</a></li>
                                <li><a href="{{ route('experience.index') }}">{{ $labels['experiences'] }}</a></li>
                                <li><a href="{{ route('reservation.index') }}">{{ $labels['reservation_page'] }}</a></li>
                                <li><a href="{{ route('contact.index') }}">{{ $labels['contact'] }}</a></li>
                            @endforelse
                        </ul>
                    </div>
                </div>

                <div class="col-xl-4 col-md-6 col-lg-4">
                    <div class="footer_widget">
                        @if(!empty($footerLogoUrl))
                            <img src="{{ $footerLogoUrl }}" alt="{{ $siteName }}" class="rb-footer__logo">
                        @endif
                        <h3 class="footer_title">{{ $siteName }}</h3>
                        <p class="newsletter_text">{{ $resolveText($settings?->site_tagline) }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="copy-right_text">
        <div class="container">
            <div class="footer_border"></div>
            <div class="row">
                <div class="col-xl-8 col-md-7 col-lg-9">
                    <p class="copy_right">{{ $footerText }}</p>
                </div>
                <div class="col-xl-4 col-md-5 col-lg-3">
                    <div class="socail_links">
                        <ul>
                            @if(!empty($settings?->facebook_url))
                                <li><a href="{{ $settings->facebook_url }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fa fa-facebook-square"></i></a></li>
                            @endif
                            @if(!empty($settings?->instagram_url))
                                <li><a href="{{ $settings->instagram_url }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fa fa-instagram"></i></a></li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
