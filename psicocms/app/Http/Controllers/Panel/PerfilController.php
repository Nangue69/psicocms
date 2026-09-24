<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\CambiarPasswordRequest;
use App\Http\Requests\Panel\GuardarPerfilRequest;
use App\Support\Imagenes;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PerfilController extends Controller
{
    private const CARPETA_AVATAR = 'avatares';

    public function index(): View
    {
        $psicologa = auth()->user();

        return view('panel.perfil.index', [
            'psicologa' => $psicologa,
            'avatar' => Imagenes::url($psicologa->avatar),
        ]);
    }

    public function guardar(GuardarPerfilRequest $peticion): RedirectResponse
    {
        $psicologa = $peticion->user();
        $datos = $peticion->safe()->only(['nombre', 'apellidos', 'email', 'telefono']);
        $cambiaAcceso = $datos['email'] !== $psicologa->email || $datos['telefono'] !== $psicologa->telefono;
        $anterior = $psicologa->avatar;

        if ($peticion->hasFile('avatar')) {
            $datos['avatar'] = Imagenes::guardarRecortada($peticion->file('avatar'), self::CARPETA_AVATAR, 1, 400);
        } elseif ($peticion->boolean('quitar_avatar')) {
            $datos['avatar'] = null;
        }

        $psicologa->update($datos);

        if (array_key_exists('avatar', $datos) && $anterior !== $psicologa->avatar) {
            Imagenes::borrar($anterior);
        }

        return redirect()
            ->route('panel.perfil')
            ->with('exito', 'Tus datos están guardados.')
            ->with('aviso', $cambiaAcceso
                ? 'Has cambiado tu email o tu teléfono: son dos de los tres datos con los que entras, así que úsalos la próxima vez que inicies sesión.'
                : null);
    }

    public function cambiarPassword(CambiarPasswordRequest $peticion): RedirectResponse
    {
        $peticion->user()->update(['password' => $peticion->input('password')]);

        return redirect()
            ->route('panel.perfil')
            ->with('exito', 'Contraseña cambiada. Úsala la próxima vez que entres.');
    }
}
