<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\AccesoRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AccesoController extends Controller
{
    public function mostrar(): View
    {
        return view('acceso.login');
    }

    public function entrar(AccesoRequest $peticion): RedirectResponse
    {
        $psicologa = $peticion->autenticar();

        Auth::login($psicologa, $peticion->boolean('recordarme'));
        $peticion->session()->regenerate();

        // Marca la primera pagina tras entrar, para que el control de "navegador cerrado"
        // (public/js/panel/sesion-navegador.js) no la confunda con una reapertura.
        return redirect()
            ->intended(route('panel.inicio'))
            ->with('exito', "¡Hola de nuevo, {$psicologa->nombre}!")
            ->with('sesion_nueva', true);
    }

    public function salir(Request $peticion): RedirectResponse
    {
        $porNavegadorCerrado = $peticion->input('motivo') === 'navegador_cerrado';

        Auth::logout();

        $peticion->session()->invalidate();
        $peticion->session()->regenerateToken();

        if ($porNavegadorCerrado) {
            return redirect()
                ->route('acceso.formulario')
                ->with('error', 'Tu sesión se cerró porque cerraste el navegador sin marcar «Mantener la sesión iniciada». Vuelve a entrar.');
        }

        return redirect()
            ->route('acceso.formulario')
            ->with('exito', 'Has cerrado sesión correctamente. ¡Hasta pronto!');
    }
}
