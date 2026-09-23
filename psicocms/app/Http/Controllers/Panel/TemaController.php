<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\ActivarTemaRequest;
use App\Services\TemaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TemaController extends Controller
{
    public const CONTACTO_DISENO = 'https://victorroblesweb.es/contacto';

    public function __construct(private TemaService $temas) {}

    public function index(): View
    {
        return view('panel.web.temas', [
            'temas' => $this->temas->disponibles(),
            'activo' => $this->temas->activo(),
            'modo' => $this->temas->modoActivo(),
            'contactoDiseno' => self::CONTACTO_DISENO,
        ]);
    }

    public function activar(ActivarTemaRequest $peticion): RedirectResponse
    {
        $datos = $peticion->validated();
        $this->temas->activar($datos['tema'], $datos['modo']);

        $nombre = $this->temas->datos($datos['tema'])['nombre'];
        $modo = $datos['modo'] === 'landing' ? 'una sola página' : 'varias páginas';

        return redirect()
            ->route('panel.web.temas')
            ->with('exito', "Tema «{$nombre}» activado en modo {$modo}. Tu web ya se ve así.");
    }
}
