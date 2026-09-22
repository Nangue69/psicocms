<?php

namespace App\Http\Middleware;

use App\Services\InstalacionService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BloquearSiInstalado
{
    public function __construct(private InstalacionService $instalacion) {}

    public function handle(Request $peticion, Closure $siguiente): Response
    {
        abort_if($this->instalacion->instalado(), 404);

        return $siguiente($peticion);
    }
}
