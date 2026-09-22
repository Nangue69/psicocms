<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Escaparate de los componentes del panel. Solo existe en entorno local.
 */
class GuiaComponentesController extends Controller
{
    public function __invoke(Request $peticion): View
    {
        $filas = collect(range(1, 42))->map(fn (int $numero) => [
            'nombre' => "Paciente de ejemplo {$numero}",
            'telefono' => '600 000 '.str_pad((string) $numero, 3, '0', STR_PAD_LEFT),
            'modalidad' => $numero % 2 ? 'online' : 'presencial',
        ]);

        $pagina = max(1, (int) $peticion->query('page', 1));

        $paginador = new LengthAwarePaginator(
            $filas->forPage($pagina, 5)->values(),
            $filas->count(),
            5,
            $pagina,
            ['path' => $peticion->url(), 'query' => $peticion->query()]
        );

        return view('panel.guia-componentes', ['paginador' => $paginador]);
    }
}
