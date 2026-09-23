<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\GuardarPlanRequest;
use App\Http\Requests\Panel\OrdenarRequest;
use App\Models\Plan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PlanController extends Controller
{
    public function index(): View
    {
        return view('panel.web.planes.index', [
            'planes' => Plan::orderBy('orden')->orderBy('id')->get()->groupBy('modalidad'),
        ]);
    }

    public function crear(): View
    {
        return view('panel.web.planes.crear', [
            'plan' => new Plan([
                'modalidad' => 'online',
                'periodo' => 'sesión',
                'activo' => true,
                'icono' => 'fa-solid fa-video',
            ]),
        ]);
    }

    public function guardar(GuardarPlanRequest $peticion): RedirectResponse
    {
        $plan = new Plan(['orden' => (int) Plan::max('orden') + 1]);
        $this->rellenar($plan, $peticion);

        return redirect()
            ->route('panel.web.planes')
            ->with('exito', "Plan «{$plan->nombre}» creado.");
    }

    public function editar(Plan $plan): View
    {
        return view('panel.web.planes.editar', ['plan' => $plan]);
    }

    public function actualizar(GuardarPlanRequest $peticion, Plan $plan): RedirectResponse
    {
        $this->rellenar($plan, $peticion);

        return redirect()
            ->route('panel.web.planes')
            ->with('exito', 'Plan guardado.');
    }

    public function eliminar(Plan $plan): RedirectResponse
    {
        $nombre = $plan->nombre;
        $plan->delete();

        return redirect()
            ->route('panel.web.planes')
            ->with('exito', "Plan «{$nombre}» eliminado.");
    }

    public function ordenar(OrdenarRequest $peticion): JsonResponse
    {
        DB::transaction(function () use ($peticion) {
            foreach (array_values($peticion->validated('orden')) as $posicion => $id) {
                Plan::whereKey($id)->update(['orden' => $posicion + 1]);
            }
        });

        return response()->json(['mensaje' => 'Orden de los planes guardado.']);
    }

    /**
     * Solo puede haber un plan destacado: al marcar uno, se desmarca el resto.
     */
    private function rellenar(Plan $plan, GuardarPlanRequest $peticion): void
    {
        $datos = $peticion->validated();

        DB::transaction(function () use ($plan, $peticion, $datos) {
            $plan->fill([
                'nombre' => $datos['nombre'],
                'modalidad' => $datos['modalidad'],
                'precio' => $datos['precio'],
                'periodo' => $datos['periodo'],
                'caracteristicas' => $peticion->caracteristicas(),
                'icono' => $datos['icono'],
                'destacado' => $peticion->boolean('destacado'),
                'activo' => $peticion->boolean('activo'),
            ])->save();

            if ($plan->destacado) {
                Plan::whereKeyNot($plan->id)->update(['destacado' => false]);
            }
        });
    }
}
