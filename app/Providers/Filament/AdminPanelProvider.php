<?php

namespace App\Providers\Filament;

use App\Models\Setting;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        $defaultLogo = 'img/Logo.png';

        $resolveAssetUrl = function (?string $path, ?string $fallback = null) use ($defaultLogo): ?string {
            if (blank($path)) {
                $path = $fallback ?: $defaultLogo;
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
                if (Storage::disk('public')->exists($candidatePath)) {
                    return Storage::disk('public')->url($candidatePath);
                }

                if (file_exists(public_path($candidatePath))) {
                    return asset($candidatePath);
                }
            }

            $fallbackPath = ltrim($fallback ?: $defaultLogo, '/');

            if ($normalizedPath !== $fallbackPath && file_exists(public_path($fallbackPath))) {
                return asset($fallbackPath);
            }

            return asset($normalizedPath);
        };

        $settings = (! app()->runningInConsole() && Schema::hasTable('settings'))
            ? Setting::query()->first()
            : null;

        $brandName = $settings?->site_name ?: 'Riad Belgika';

        $brandLogo = asset($defaultLogo);

        $favicon = asset('img/Logo.png');

        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->brandName($brandName)
            ->brandLogo($brandLogo)
            ->brandLogoHeight('40px')
            ->favicon($favicon)
            ->colors([
                'primary' => Color::Amber,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
                FilamentInfoWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
