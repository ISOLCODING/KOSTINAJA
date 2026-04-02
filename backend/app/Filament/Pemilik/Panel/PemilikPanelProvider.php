<?php

namespace App\Filament\Pemilik\Panel;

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
use Illuminate\View\Middleware\ShareErrorsFromSession;

class PemilikPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('pemilik')
            ->path('pemilik')
            ->login()
            ->colors([
                'primary' => '#FF6B35',
                'secondary' => '#00C2BA',
                'danger' => '#FF4D4D',
                'success' => '#00C996',
                'warning' => '#FFD166',
                'info' => '#3B82F6',
                'gray' => Color::Slate,
            ])
            ->font('Space Grotesk')
            ->brandName('KOSTIN | Owner Panel')
            ->darkMode(true)
            ->discoverResources(in: app_path('Filament/Pemilik/Resources'), for: 'App\\Filament\\Pemilik\\Resources')
            ->discoverPages(in: app_path('Filament/Pemilik/Pages'), for: 'App\\Filament\\Pemilik\\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Pemilik/Widgets'), for: 'App\\Filament\\Pemilik\\Widgets')
            ->widgets([
                // Widgets handled by discovery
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
