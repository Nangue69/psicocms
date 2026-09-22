<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Articulo;
use App\Models\Cita;
use App\Models\Paciente;
use App\Services\AjustesService;
use App\Services\DisponibilidadService;
use Illuminate\View\View;

class InicioController extends Controller
{
    public function __invoke(DisponibilidadService $disponibilidad, AjustesService $ajustes): View
    {
        $hoy = today();

        return view('panel.inicio.index', [
            'estadisticas' => [
                'citas_hoy' => Cita::activas()->whereDate('fecha', $hoy)->count(),
                'pacientes_activos' => Paciente::where('estado', 'activo')->count(),
                'articulos' => Articulo::where('estado', 'publicado')->count(),
                'borradores' => Articulo::where('estado', 'borrador')->count(),
                'citas_mes' => Cita::activas()->whereYear('fecha', $hoy->year)->whereMonth('fecha', $hoy->month)->count(),
                'pendientes' => Cita::where('estado', 'pendiente')->whereDate('fecha', '>=', $hoy)->count(),
            ],
            'citasHoy' => Cita::query()
                ->with('paciente')
                ->activas()
                ->whereDate('fecha', $hoy)
                ->orderBy('hora_inicio')
                ->get(),
            'resumenSemanal' => $disponibilidad->resumenSemanal(),
            'avisos' => [
                'sin_horarios' => ! $disponibilidad->tieneHorarios(),
                'periodo_en_curso' => $disponibilidad->periodoEnCurso(),
                'email_sin_configurar' => ! $ajustes->booleano('smtp_activo'),
            ],
        ]);
    }
}
