<?php

namespace App\Providers;

use App\Models\Setting;
use App\Services\ImageService;
use App\Services\VisitorTrackerService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->environment('production') || str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        View::composer('*', function ($view) {
            try {
                $settings = Cache::remember('web_settings_global', 3600, function () {
                    return Setting::pluck('value', 'key')->toArray();
                });

                if (! is_array($settings)) {
                    $settings = [];
                }

                // Resolve asset URLs per request so host/scheme never poison shared cache across domains
                $settings['logo_url'] = ImageService::resolvePublicUrl($settings['logo'] ?? null, 'assets/images/appsi-logo.png');
                $settings['favicon_url'] = ImageService::resolvePublicUrl($settings['favicon'] ?? null, 'assets/images/appsi-logo.png');
                $settings['og_image_url'] = ImageService::resolvePublicUrl($settings['og_image'] ?? null, 'assets/images/appsi-logo.png');
                $settings['hero_image_url'] = ImageService::resolvePublicUrl($settings['hero_image'] ?? null, 'assets/images/ketua-hero.webp');
                $settings['foto_ketua_profil_url'] = ImageService::resolvePublicUrl($settings['foto_ketua_profil'] ?? null, 'assets/images/ketua-appsi-banyuasin.webp');
                $settings['foto_ketua_semangat_url'] = ImageService::resolvePublicUrl($settings['foto_ketua_semangat'] ?? null, 'assets/images/ketua-semangat.webp');

                $view->with('webSetting', $settings);
            } catch (\Throwable $e) {
                $view->with('webSetting', []);
            }
        });

        View::composer('layouts.public', function ($view) {
            try {
                $stats = VisitorTrackerService::getRealVisitorStats();
                $view->with('visitorStats', $stats);
            } catch (\Throwable $e) {
                $view->with('visitorStats', [
                    'today' => 1,
                    'yesterday' => 0,
                    'this_month' => 1,
                    'total_visitors' => 1,
                    'total_hits' => 1,
                    'online' => 1,
                ]);
            }
        });
    }
}
