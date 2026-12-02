<?php

namespace App\Providers;

use App\Services\CurrencyService;
use App\Services\WeatherService;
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
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        View::composer('layouts.app', function ($view) {
            if (auth()->check()) {
                $currencyService = app(CurrencyService::class);
                $weatherService = app(WeatherService::class);

                $view->with('topFxTicker', $currencyService->getLiveRates());
                $view->with('topWeather', $weatherService->getWeatherAt(-6.1970, 106.8480, 'jakarta_top'));
            }
        });
    }
}
