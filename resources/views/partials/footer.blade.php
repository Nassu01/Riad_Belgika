
@php
    $locale = app()->getLocale();
    $isEnglish = $locale === 'en';

    $labels = $isEnglish
        ? [
            'navigation' => 'Navigation',
            'contact' => 'Contact',
            'follow_us' => 'Follow Us',
            'fallback_link' => 'Link',
        ]
        : [
            'navigation' => 'Navigation',
            'contact' => 'Contact',
            'follow_us' => 'Suivez-nous',
            'fallback_link' => 'Lien',
        ];

    $footerLinks = $settings?->footer_links ?? [];

    $resolveText = function ($value) use ($locale) {
        if (is_array($value)) {
            return $value[$locale] ?? $value['fr'] ?? $value['en'] ?? reset($value);
        }

        return $value;
    };

    $siteName = $settings?->site_name ?? 'Riad Belgika';
    $siteTagline = $resolveText($settings?->site_tagline) ?? '';
    $footerText = $resolveText($settings?->footer_text) ?? '';
@endphp

<footer class="site-footer">
    <div class="site-footer__container">
        <div class="site-footer__top">
            <div class="site-footer__brand">
                <a href="{{ url('/') }}" class="site-footer__logo" aria-label="{{ $siteName }}">
                    <span class="site-footer__logo-text">RB</span>
                </a>

                @if(!empty($siteTagline))
                    <p class="site-footer__description">
                        {{ $siteTagline }}
                    </p>
                @endif
            </div>

            <div class="site-footer__nav">
                <h3 class="site-footer__title">{{ $labels['navigation'] }}</h3>

                <ul class="site-footer__links">
                    @foreach ($footerLinks as $link)
                        <li>
                            <a href="{{ $link['url'] ?? '#' }}">
                                {{ $link['label'] ?? $labels['fallback_link'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="site-footer__info">
                <h3 class="site-footer__title">{{ $labels['contact'] }}</h3>

                <ul class="site-footer__contact">
                    @if(!empty($settings?->contact_email))
                        <li>
                            <a href="mailto:{{ $settings->contact_email }}">
                                {{ $settings->contact_email }}
                            </a>
                        </li>
                    @endif

                    @if(!empty($settings?->contact_phone))
                        <li>
                            <a href="tel:{{ preg_replace('/\s+/', '', $settings->contact_phone) }}">
                                {{ $settings->contact_phone }}
                            </a>
                        </li>
                    @endif

                    @if(!empty($settings?->contact_address))
                        <li>{{ $settings->contact_address }}</li>
                    @endif
                </ul>
            </div>
        </div>

        <div class="site-footer__bottom">
            <div>
                {{ $footerText }}
            </div>

            <div class="site-footer__socials" aria-label="{{ $labels['follow_us'] }}">
                @if(!empty($settings?->instagram_url))
                    <a href="{{ $settings->instagram_url }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="5"></rect>
                            <circle cx="12" cy="12" r="4"></circle>
                            <path d="M17.5 6.5h.01"></path>
                        </svg>
                    </a>
                @endif

                @if(!empty($settings?->facebook_url))
                    <a href="{{ $settings->facebook_url }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M15 8h-2a2 2 0 0 0-2 2v3H9v3h2v5h3v-5h2.2l.8-3H14v-2a1 1 0 0 1 1-1h2V8Z"></path>
                        </svg>
                    </a>
                @endif
            </div>
        </div>
    </div>
</footer>