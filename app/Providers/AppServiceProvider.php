<?php

namespace App\Providers;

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
        // Təhlükəsizlik qoruması: production-da debug heç bir halda aktiv olmasın.
        // Əks halda stack trace, SQL sorğuları və mühit dəyişənləri istifadəçiyə görünə bilər.
        if ($this->app->environment('production') && config('app.debug')) {
            config(['app.debug' => false]);
        }
    }
}
