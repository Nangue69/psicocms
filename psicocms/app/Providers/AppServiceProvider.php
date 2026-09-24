<?php

namespace App\Providers;

use App\Services\AjustesService;
use App\Services\DisponibilidadService;
use App\View\Composers\PublicoComposer;
use Carbon\CarbonImmutable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(AjustesService::class);
        $this->app->singleton(DisponibilidadService::class);
    }

    public function boot(): void
    {
        Carbon::setLocale('es');
        CarbonImmutable::setLocale('es');

        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        View::composer('themes.*', PublicoComposer::class);

        View::composer('instalacion.*', function ($vista) {
            $vista->with('listaPasos', [
                1 => ['titulo' => 'Base de datos', 'detalle' => 'Conexión y creación'],
                2 => ['titulo' => 'Tu cuenta', 'detalle' => 'Datos de acceso'],
                3 => ['titulo' => 'Tu información', 'detalle' => 'Lo que verá la gente'],
                4 => ['titulo' => 'Tu foto', 'detalle' => 'Imagen principal'],
                5 => ['titulo' => 'Diseño', 'detalle' => 'Elige tu tema'],
            ]);
        });
    }
}
