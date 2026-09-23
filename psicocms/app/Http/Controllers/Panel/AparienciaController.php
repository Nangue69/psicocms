<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\GuardarAparienciaRequest;
use Illuminate\Http\JsonResponse;

class AparienciaController extends Controller
{
    public function guardar(GuardarAparienciaRequest $peticion): JsonResponse
    {
        $peticion->user()->update([
            'tema_panel' => $peticion->input('tema'),
            'color_panel' => $peticion->input('color'),
        ]);

        return response()->json(['guardado' => true]);
    }
}
