<?php

use App\Http\Middleware\BloquearSiInstalado;
use App\Http\Middleware\RedirigirSiAutenticada;
use App\Http\Middleware\SeccionActiva;
use App\Http\Middleware\VerificarInstalacion;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'instalado' => VerificarInstalacion::class,
            'sin.instalar' => BloquearSiInstalado::class,
            'invitada' => RedirigirSiAutenticada::class,
            'seccion' => SeccionActiva::class,
        ]);

        $middleware->redirectGuestsTo(fn () => route('acceso.formulario'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Formulario abierto demasiado tiempo: en vez de la pagina 419 en blanco,
        // se vuelve al formulario con un aviso claro y los datos ya escritos.
        // Laravel convierte el TokenMismatchException en un HttpException 419 antes de llegar aqui.
        $exceptions->render(function (HttpException $e, Request $peticion) {
            if ($e->getStatusCode() !== 419 || $peticion->expectsJson()) {
                return null;
            }

            return redirect()->back()
                ->withInput($peticion->except(['_token', 'password', 'password_confirmation', 'db_password']))
                ->with('error', 'La página llevaba mucho rato abierta y ha caducado por seguridad. Vuelve a intentarlo.');
        });
    })->create();
