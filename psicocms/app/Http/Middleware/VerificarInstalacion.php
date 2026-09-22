<?php

namespace App\Http\Middleware;

use App\Services\InstalacionService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificarInstalacion
{
    public function __construct(private InstalacionService $instalacion) {}

    public function handle(Request $peticion, Closure $siguiente): Response
    {
        if (! $this->instalacion->instalado()) {
            return redirect()->route('instalacion.paso', ['paso' => 1]);
        }

        return $siguiente($peticion);
    }
}
