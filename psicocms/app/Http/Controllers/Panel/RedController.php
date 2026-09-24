<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\GuardarRedesRequest;
use App\Services\AjustesService;
use App\Support\RedesSociales;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RedController extends Controller
{
    public function __construct(private AjustesService $ajustes) {}

    public function index(): View
    {
        return view('panel.web.redes', [
            'redes' => RedesSociales::REDES,
            'enlaces' => collect(RedesSociales::claves())
                ->mapWithKeys(fn (string $clave) => [$clave => (string) $this->ajustes->obtener($clave, '')])
                ->all(),
            'seccionActiva' => $this->ajustes->booleano('seccion_redes', true),
        ]);
    }

    public function guardar(GuardarRedesRequest $peticion): RedirectResponse
    {
        $enviadas = (array) $peticion->input('redes', []);

        $this->ajustes->guardarVarios(
            collect(RedesSociales::claves())
                ->mapWithKeys(fn (string $clave) => [$clave => (string) ($enviadas[$clave] ?? '')])
                ->all(),
            'redes'
        );

        return redirect()
            ->route('panel.web.redes')
            ->with('exito', 'Redes guardadas. Solo se ven en tu web las que tienen enlace.');
    }
}
