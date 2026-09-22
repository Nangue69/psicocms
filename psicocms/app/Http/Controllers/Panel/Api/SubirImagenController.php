<?php

namespace App\Http\Controllers\Panel\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\SubirImagenEditorRequest;
use App\Support\Imagenes;
use Illuminate\Http\JsonResponse;

/**
 * Imagenes que se insertan dentro de los textos del editor (Jodit).
 */
class SubirImagenController extends Controller
{
    public function __invoke(SubirImagenEditorRequest $peticion): JsonResponse
    {
        $carpeta = 'editor/'.now()->format('Y/m');

        $urls = collect($peticion->file('imagenes'))
            ->map(fn ($archivo) => Imagenes::url(Imagenes::guardar($archivo, $carpeta)))
            ->values()
            ->all();

        return response()->json([
            'success' => true,
            'files' => $urls,
            'message' => count($urls) === 1 ? 'Imagen añadida.' : count($urls).' imágenes añadidas.',
        ]);
    }
}
