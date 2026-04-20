<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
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
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\Support\Facades\FilamentView;
use Illuminate\Support\Facades\Blade;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->brandName('Panel administrativo')
            ->colors([
                'primary' => Color::Indigo,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->renderHook(
                'panels::body.end',
                // Esta función es como una "puerta trasera" para meter nuestro propio código al final de la página
                fn () => Blade::render('
                    <style>
                        .fi-topbar {
                            background: rgba(255, 255, 255, 0.8) !important;
                            backdrop-filter: blur(8px) !important;
                            border-bottom: 1px solid rgba(0, 0, 0, 0.05) !important;
                        }

                        .dark .fi-topbar {
                            background: rgba(24, 24, 27, 0.8) !important;
                            border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important;
                        }

                        /* Estas reglas son para que las tarjetas de datos tengan un borde */
                        .fi-section, .fi-ta-ctn {
                            box-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.05) !important;
                            border: 1px solid rgb(226 232 240) !important;
                        }

                        .dark .fi-section, .dark .fi-ta-ctn {
                            border: 1px solid rgba(255, 255, 255, 0.05) !important;
                        }

                        .fi-theme-switcher {
                            display: grid !important;
                            grid-template-columns: 1fr 1fr !important;
                            gap: 0.25rem !important;
                            margin-bottom: 0.25rem !important;
                        }
                        
                        .fi-theme-switcher-btn[x-on\:click*="system"] {
                            display: none !important;
                        }

                        body .fi-pagination-records-per-page-select-ctn,
                        body .fi-pagination-records-per-page-select {
                            display: none !important;
                            visibility: hidden !important;
                            opacity: 0 !important;
                            height: 0 !important;
                            width: 0 !important;
                            position: absolute !important;
                            overflow: hidden !important;
                        }

                        body .fi-pagination {
                            display: grid !important;
                            grid-template-columns: 1fr auto 1fr !important;
                            width: 100% !important;
                            align-items: center !important;
                        }
                        
                        body .fi-pagination-overview { 
                            display: block !important;
                            grid-column: 1 !important; 
                            text-align: left !important;
                            font-size: 0.85rem !important;
                            opacity: 0.8 !important;
                        }
                        
                        body .fi-pagination-items { 
                            grid-column: 2 !important; 
                        }
                        .fi-header > div {
                            display: flex !important;
                            flex-direction: column !important;
                            gap: 0.25rem !important;
                        }

                        .fi-header-title {
                            order: 1 !important;
                        }

                        .fi-breadcrumbs {
                            order: 2 !important;
                        }
                        .fi-form .fi-form-actions, 
                        .fi-form .fi-page-main {
                            max-width: 54rem !important;
                            width: 100% !important;
                            margin-left: auto !important;
                            margin-right: auto !important;
                        }

                        .fi-header-title, .fi-breadcrumbs {
                            text-align: left !important;
                        }
                        thead th:first-child input[type="checkbox"], 
                        thead th:first-child label,
                        .fi-ta-selection-indicator {
                            display: none !important;
                        }

                        [class*="fi-ta-header-cell-role"] > div,
                        [class*="fi-ta-header-cell-role"] > button,
                        [class*="fi-ta-col-role"] > div {
                            justify-content: flex-start !important;
                            text-align: left !important;
                        }

                    </style>

                    <script>
                        // Estos eventos escuchan cuando haces click en "Seleccionar todo" fuera de la tabla
                        document.addEventListener("alpine:init", () => {
                            window.addEventListener("selectAllTableRecords", () => {
                                document.querySelectorAll("[x-data*=\'filamentTable\']").forEach(el => {
                                    if (el.__x && el.__x.$data) el.__x.$data.selectAllRecords();
                                    else if (el._x_dataStack) el._x_dataStack[0].selectAllRecords();
                                });
                            });
                            window.addEventListener("deselectAllTableRecords", () => {
                                document.querySelectorAll("[x-data*=\'filamentTable\']").forEach(el => {
                                    if (el.__x && el.__x.$data) el.__x.$data.deselectAllRecords();
                                    else if (el._x_dataStack) el._x_dataStack[0].deselectAllRecords();
                                });
                            });
                        });
                    </script>
                '),
            )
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
