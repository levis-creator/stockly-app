<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->authGuard('web')
            ->authPasswordBroker('users')
            ->sidebarCollapsibleOnDesktop()
            ->globalSearch(false)
            ->colors([
                'primary' => Color::Blue,
            ])
            ->discoverResources(in: app_path('Interfaces/Filament/Resources'), for: 'App\\Interfaces\\Filament\\Resources')
            ->discoverPages(in: app_path('Interfaces/Filament/Pages'), for: 'App\\Interfaces\\Filament\\Pages')
            ->databaseNotifications()
            ->userMenuItems([
                'profile' => \Filament\Navigation\MenuItem::make()
                    ->label('My Profile')
                    ->url(fn (): string => \App\Interfaces\Filament\Pages\Profile::getUrl())
                    ->icon('heroicon-o-user-circle')
                    ->sort(1),
                'settings' => \Filament\Navigation\MenuItem::make()
                    ->label('Settings')
                    ->url(fn (): string => \App\Interfaces\Filament\Pages\Settings::getUrl())
                    ->icon('heroicon-o-cog-6-tooth')
                    ->sort(2),
                'documentation' => \Filament\Navigation\MenuItem::make()
                    ->label('Documentation')
                    ->url('/docs')
                    ->icon('heroicon-o-book-open')
                    ->sort(3)
                    ->openUrlInNewTab(),
            ])
            ->discoverWidgets(in: app_path('Interfaces/Filament/Widgets'), for: 'App\\Interfaces\\Filament\\Widgets')
            ->widgets([
                \App\Interfaces\Filament\Widgets\SystemStatsWidget::class,
                \App\Interfaces\Filament\Widgets\RecentActivityWidget::class,
                \App\Interfaces\Filament\Widgets\SalesChartWidget::class,
                \App\Interfaces\Filament\Widgets\LowStockWidget::class,
                \App\Interfaces\Filament\Widgets\CompanyOverviewWidget::class,
                \App\Interfaces\Filament\Widgets\UserActivityWidget::class,
                Widgets\AccountWidget::class,
                Widgets\FilamentInfoWidget::class,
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
                \App\Http\Middleware\CheckAdminAccess::class,
            ])
            ->renderHook(
                \Filament\View\PanelsRenderHook::SCRIPTS_AFTER,
                fn (): string => view('filament.components.user-settings')->render(),
            );
    }
}
