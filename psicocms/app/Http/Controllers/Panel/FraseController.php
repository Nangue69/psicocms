<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\GuardarFrasesRequest;
use App\Services\AjustesService;
use App\Support\FrasesPublicas;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FraseController extends Controller
{
    public function __construct(private AjustesService $ajustes) {}

    public function index(): View
    {
        return view('panel.web.frases', [
            'grupos' => FrasesPublicas::porGrupos(),
            'valores' => collect(FrasesPublicas::FRASES)
                ->map(fn (array $frase, string $clave) => (string) $this->ajustes->obtener($clave, $frase['original']))
                ->all(),
        ]);
    }

    public function guardar(GuardarFrasesRequest $peticion): RedirectResponse
    {
        $enviadas = (array) $peticion->input('frases', []);

        $this->ajustes->guardarVarios(
            collect(FrasesPublicas::FRASES)
                ->mapWithKeys(fn (array $frase, string $clave) => [
                    $clave => trim((string) ($enviadas[$clave] ?? '')) ?: $frase['original'],
                ])
                ->all(),
            'frases'
        );

        return redirect()
            ->route('panel.web.frases')
            ->with('exito', 'Textos guardados. Ya se ven así en tu web.');
    }
}
