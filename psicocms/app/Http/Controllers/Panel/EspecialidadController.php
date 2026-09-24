<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\GuardarEspecialidadRequest;
use App\Http\Requests\Panel\OrdenarRequest;
use App\Models\Especialidad;
use App\Support\Slug;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class EspecialidadController extends Controller
{
    public function index(Request $peticion): View
    {
        $especialidades = Especialidad::orderBy('orden')->orderBy('id')->get();

        return view('panel.web.especialidades', [
            'especialidades' => $especialidades,
            'editando' => ctype_digit((string) $peticion->query('editar'))
                ? $especialidades->firstWhere('id', (int) $peticion->query('editar'))
                : null,
        ]);
    }

    public function guardar(GuardarEspecialidadRequest $peticion): RedirectResponse
    {
        $especialidad = Especialidad::create($peticion->validated() + [
            'slug' => Slug::unico($peticion->validated('nombre'), Especialidad::class, null, 'especialidad'),
            'activa' => $peticion->boolean('activa'),
            'orden' => (int) Especialidad::max('orden') + 1,
        ]);

        return redirect()
            ->route('panel.web.especialidades')
            ->with('exito', "Especialidad «{$especialidad->nombre}» creada.");
    }

    public function actualizar(GuardarEspecialidadRequest $peticion, Especialidad $especialidad): RedirectResponse
    {
        $especialidad->update($peticion->validated() + [
            'slug' => Slug::unico($peticion->validated('nombre'), Especialidad::class, $especialidad->id, 'especialidad'),
            'activa' => $peticion->boolean('activa'),
        ]);

        return redirect()
            ->route('panel.web.especialidades')
            ->with('exito', 'Especialidad guardada.');
    }

    public function eliminar(Especialidad $especialidad): RedirectResponse
    {
        $nombre = $especialidad->nombre;
        $especialidad->delete();

        return redirect()
            ->route('panel.web.especialidades')
            ->with('exito', "Especialidad «{$nombre}» eliminada.");
    }

    public function ordenar(OrdenarRequest $peticion): JsonResponse
    {
        DB::transaction(function () use ($peticion) {
            foreach (array_values($peticion->validated('orden')) as $posicion => $id) {
                Especialidad::whereKey($id)->update(['orden' => $posicion + 1]);
            }
        });

        return response()->json(['mensaje' => 'Orden de las especialidades guardado.']);
    }
}
