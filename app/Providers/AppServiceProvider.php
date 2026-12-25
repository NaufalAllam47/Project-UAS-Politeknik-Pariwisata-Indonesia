<?php

namespace App\Providers;

use App\Support\Navigation;
use App\Support\SiteSettings;
use Carbon\Carbon;
use Illuminate\Support\Facades\App;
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
        App::setLocale('id');
        Carbon::setLocale('id');

        View::composer('*', function ($view) {
            $view->with('siteSettings', SiteSettings::all());
        });

        View::composer(['components.navbar', 'components.footer'], function ($view) {
            $view->with('navProdis', Navigation::prodis());
        });
    }
}
