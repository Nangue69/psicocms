<?php

namespace App\Http\Controllers\Panel\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\ConsultarHuecosRequest;
use App\Models\Cita;
use App\Services\DisponibilidadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;

class DisponibilidadApiController extends Controller
{
    public function __invoke(ConsultarHuecosRequest $peticion, DisponibilidadService $disponibilidad): JsonResponse
    {
        $datos = $peticion->validated();
        $fecha = Carbon::createFromFormat('Y-m-d', $datos['fecha'])->startOfDay();
        $modalidad = $datos['modalidad'];
        $cita = isset($datos['cita_id']) ? Cita::find($datos['cita_id']) : null;

        $bloqueo = $disponibilidad->diaBloqueado($fecha, $modalidad);
        $huecos = $disponibilidad->huecosDelDia($fecha, $modalidad, $cita?->id);

        // Al editar una cita sin moverla, su hora actual siempre se ofrece aunque ya no este en la
        // rejilla (horario cambiado, fecha pasada...), para poder guardar otros cambios.
        $esSuHueco = $cita && $cita->fecha->toDateString() === $fecha->toDateString() && $cita->modalidad === $modalidad;

        if ($esSuHueco && ! collect($huecos)->contains('hora', $cita->inicio)) {
            $huecos[] = ['hora' => $cita->inicio, 'fin' => $cita->fin, 'libre' => true, 'motivo' => null];
            usort($huecos, fn ($a, $b) => strcmp($a['hora'], $b['hora']));
        }

        $huecos = array_map(fn ($hueco) => $hueco + ['actual' => $esSuHueco && $hueco['hora'] === $cita->inicio], $huecos);

        // Si ese dia no se puede reservar, se sugiere el primero que si (mismas reglas que al guardar).
        $proximo = ! collect($huecos)->contains('libre', true)
            ? $disponibilidad->proximoDiaReservable($fecha->copy()->addDay(), $modalidad)
            : null;

        return response()->json([
            'fecha' => $fecha->toDateString(),
            'fecha_texto' => ucfirst($fecha->translatedFormat('l j \d\e F')),
            'modalidad' => $modalidad,
            'duracion' => $disponibilidad->duracion($modalidad),
            'bloqueo' => $bloqueo && ! $esSuHueco ? $disponibilidad->textoBloqueo($bloqueo, $fecha, $modalidad) : null,
            'bloqueo_tipo' => $bloqueo && ! $esSuHueco ? $bloqueo : null,
            'huecos' => $huecos,
            'proximo_dia' => $proximo?->toDateString(),
            'proximo_dia_texto' => $proximo?->translatedFormat('l j \d\e F'),
        ]);
    }
}
