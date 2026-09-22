<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\PeriodoVacacionesRequest;
use App\Models\Cita;
use App\Models\PeriodoVacaciones;
use Illuminate\Http\RedirectResponse;

class PeriodoVacacionesController extends Controller
{
    public function guardar(PeriodoVacacionesRequest $peticion): RedirectResponse
    {
        $periodo = PeriodoVacaciones::create($peticion->validated());

        $citasDentro = Cita::query()
            ->activas()
            ->whereDate('fecha', '>=', $periodo->fecha_inicio)
            ->whereDate('fecha', '<=', $periodo->fecha_fin)
            ->count();

        $mensaje = 'Vacaciones añadidas del '.$periodo->fecha_inicio->translatedFormat('j \d\e F')
            .' al '.$periodo->fecha_fin->translatedFormat('j \d\e F').'. Esos días no se podrán reservar.';

        if ($citasDentro > 0) {
            return back()->with('aviso', $mensaje." Ojo: ya tienes {$citasDentro} "
                .($citasDentro === 1 ? 'cita' : 'citas').' en esas fechas. Revísalas en el listado de citas.');
        }

        return back()->with('exito', $mensaje);
    }

    public function eliminar(PeriodoVacaciones $periodo): RedirectResponse
    {
        $periodo->delete();

        return back()->with('exito', 'Periodo de vacaciones eliminado. Esos días vuelven a estar disponibles.');
    }
}
