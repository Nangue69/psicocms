<?php

namespace App\Http\Controllers;

use App\Services\ContenidoWebService;
use App\Services\TemaService;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Vista previa de un tema con los datos reales, sin activarlo. Solo con sesion iniciada.
 */
class VistaPreviaController extends Controller
{
    public function __construct(
        private TemaService $temas,
        private ContenidoWebService $contenido,
    ) {}

    public function __invoke(Request $peticion, string $tema): View
    {
        abort_unless($this->temas->existe($tema), 404);

        $modo = in_array($peticion->query('modo'), ['landing', 'multipagina'], true)
            ? $peticion->query('modo')
            : $this->temas->modoActivo();

        return view($this->temas->layout($modo), [
            'tema' => $tema,
            'datosTema' => $this->temas->datos($tema),
            'modo' => $modo,
            'secciones' => $this->temas->secciones($tema),
            'esVistaPrevia' => true,
            'web' => $this->contenido,
            'temas' => $this->temas,
        ] + $this->contenido->todo());
    }
}
