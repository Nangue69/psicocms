<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Support\MenuPanel;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SeccionPendienteController extends Controller
{
    public function __invoke(Request $peticion): View
    {
        $seccion = MenuPanel::pendientes()[$peticion->route()->defaults['seccion'] ?? ''] ?? null;

        abort_if($seccion === null, 404);

        return view('panel.pendiente', ['seccion' => $seccion]);
    }
}
