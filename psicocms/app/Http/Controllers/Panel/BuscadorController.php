<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Services\BuscadorService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BuscadorController extends Controller
{
    public function __construct(private BuscadorService $buscador) {}

    public function __invoke(Request $peticion): View
    {
        $texto = mb_substr(trim((string) $peticion->query('q')), 0, 80);
        $tipo = array_key_exists((string) $peticion->query('tipo'), BuscadorService::TIPOS)
            ? $peticion->query('tipo')
            : null;

        return view('panel.buscador.index', [
            'texto' => $texto,
            'tipo' => $tipo,
            'tipos' => BuscadorService::TIPOS,
        ] + $this->buscador->buscar($texto, $tipo));
    }
}
