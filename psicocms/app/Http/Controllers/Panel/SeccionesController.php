<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\GuardarSeccionesRequest;
use App\Services\AjustesService;
use App\Support\SeccionesWeb;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SeccionesController extends Controller
{
    public function __construct(private AjustesService $ajustes) {}

    public function index(): View
    {
        return view('panel.config.secciones', [
            'grupos' => SeccionesWeb::porGrupos(),
            'activas' => $this->estadoActual(),
        ]);
    }

    public function guardar(GuardarSeccionesRequest $peticion): RedirectResponse
    {
        $marcadas = (array) $peticion->input('secciones', []);

        $this->ajustes->guardarVarios(
            collect(array_keys(SeccionesWeb::SECCIONES))
                ->mapWithKeys(fn (string $clave) => [$clave => (bool) ($marcadas[$clave] ?? false)])
                ->all(),
            'secciones'
        );

        return redirect()
            ->route('panel.config.secciones')
            ->with('exito', 'Guardado. Tu web ya muestra solo las secciones que has dejado activas.');
    }

    private function estadoActual(): array
    {
        return collect(array_keys(SeccionesWeb::SECCIONES))
            ->mapWithKeys(fn (string $clave) => [$clave => $this->ajustes->booleano($clave, true)])
            ->all();
    }
}
