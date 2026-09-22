<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirigirSiAutenticada
{
    public function handle(Request $peticion, Closure $siguiente): Response
    {
        if (Auth::check()) {
            return redirect()->route('panel.inicio');
        }

        return $siguiente($peticion);
    }
}
