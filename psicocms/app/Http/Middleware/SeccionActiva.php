<?php

namespace App\Http\Middleware;

use App\Services\AjustesService;
use App\Support\SeccionesWeb;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Corta el paso a las rutas publicas de una seccion apagada en el panel: 404, como si no existiera.
 * Se usa asi:  Route::get('blog', ...)->middleware('seccion:blog');
 */
class SeccionActiva
{
    public function __construct(private AjustesService $ajustes) {}

    public function handle(Request $peticion, Closure $siguiente, string $seccion): Response
    {
        $clave = SeccionesWeb::clave($seccion);

        abort_unless($clave && $this->ajustes->booleano($clave, true), 404);

        return $siguiente($peticion);
    }
}
