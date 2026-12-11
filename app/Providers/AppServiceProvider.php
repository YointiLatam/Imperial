<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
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
        // En producción todos los enlaces y redirecciones salen con https, para que
        // nunca lleven al visitante a la versión http (donde la sesión no existe).
        if ($this->app->isProduction()) {
            URL::forceScheme('https');
        }
    }
}
