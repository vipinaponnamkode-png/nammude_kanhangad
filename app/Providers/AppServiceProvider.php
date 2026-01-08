<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Banner;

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
        // Share active alerts count and latest active alert to all views
        View::composer('*', function ($view) {
                $activeBanners = Banner::where('is_active', 1)
                    ->orderBy('created_at', 'desc')
                    ->get();

                $view->with('activeBannersCount', $activeBanners->count());
                $view->with('latestBanner', $activeBanners->first());
            });
    }
}
