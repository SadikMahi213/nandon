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
            ->passwordReset()
            ->colors([
                'primary' => Color::Amber,
                'danger' => Color::Rose,
                'gray' => Color::Gray,
                'info' => Color::Blue,
                'success' => Color::Emerald,
                'warning' => Color::Orange,
            ])
            ->font('Poppins')
            ->brandName('Nandon Foods')
            ->favicon(asset('favicon.ico'))
            ->discoverResources(in: app_path('Modules/User/Filament/Resources'), for: 'App\\Modules\\User\\Filament\\Resources')
            ->discoverResources(in: app_path('Modules/Inventory/Filament/Resources'), for: 'App\\Modules\\Inventory\\Filament\\Resources')
            ->discoverResources(in: app_path('Modules/Dealer/Filament/Resources'), for: 'App\\Modules\\Dealer\\Filament\\Resources')
            ->discoverResources(in: app_path('Modules/RawMaterial/Filament/Resources'), for: 'App\\Modules\\RawMaterial\\Filament\\Resources')
            ->discoverResources(in: app_path('Modules/Processing/Filament/Resources'), for: 'App\\Modules\\Processing\\Filament\\Resources')
            ->discoverResources(in: app_path('Modules/Order/Filament/Resources'), for: 'App\\Modules\\Order\\Filament\\Resources')
            ->discoverResources(in: app_path('Modules/Delivery/Filament/Resources'), for: 'App\\Modules\\Delivery\\Filament\\Resources')
            ->discoverResources(in: app_path('Modules/DuePayment/Filament/Resources'), for: 'App\\Modules\\DuePayment\\Filament\\Resources')
            ->discoverResources(in: app_path('Modules/Wastage/Filament/Resources'), for: 'App\\Modules\\Wastage\\Filament\\Resources')
            ->discoverPages(in: app_path('Modules/Dashboard/Filament/Pages'), for: 'App\\Modules\\Dashboard\\Filament\\Pages')
            ->discoverPages(in: app_path('Modules/Report/Filament/Pages'), for: 'App\\Modules\\Report\\Filament\\Pages')
            ->discoverPages(in: app_path('Modules/FraudDetection/Filament/Pages'), for: 'App\\Modules\\FraudDetection\\Filament\\Pages')
            ->discoverPages(in: app_path('Modules/Audit/Filament/Pages'), for: 'App\\Modules\\Audit\\Filament\\Pages')
            ->discoverWidgets(in: app_path('Modules/Dashboard/Widgets'), for: 'App\\Modules\\Dashboard\\Widgets')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->widgets([
                \App\Modules\Dashboard\Widgets\StatsOverviewWidget::class,
                \App\Modules\Dashboard\Widgets\RecentOrdersWidget::class,
                \App\Modules\Dashboard\Widgets\StockAlertWidget::class,
                \App\Modules\Dashboard\Widgets\DailyProductionChart::class,
                \App\Modules\Dashboard\Widgets\DueCollectionWidget::class,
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
            ])
            ->spa()
            ->maxContentWidth('Full')
            ->sidebarCollapsibleOnDesktop();
    }
}
