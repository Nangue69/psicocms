<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\MoverCitaRequest;
use App\Http\Requests\Panel\RangoCalendarioRequest;
use App\Models\Cita;
use App\Services\CitaService;
use App\Services\DisponibilidadService;
use App\Support\Telefono;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class CalendarioController extends Controller
{
    private const ESTADOS_MOVIBLES = ['pendiente', 'confirmada'];

    public function __construct(
        private CitaService $citas,
        private DisponibilidadService $disponibilidad,
    ) {}

    public function index(Request $peticion): View
    {
        $fecha = $this->fechaValida($peticion->query('fecha')) ?? today();

        $cita = new Cita([
            'modalidad' => 'online',
            'fecha' => $fecha->copy()->max(today()),
            'estado' => 'confirmada',
        ]);

        return view('panel.citas.calendario', [
            'cita' => $cita,
            'fechaInicial' => $fecha->toDateString(),
            'configuracion' => [
                'fechaInicial' => $fecha->toDateString(),
                'hoy' => today()->toDateString(),
                'franjas' => $this->disponibilidad->franjasSemanales(),
                'huecos' => collect(DisponibilidadService::MODALIDADES)
                    ->map(fn ($modalidad) => $this->disponibilidad->slotsMarcados($modalidad))->all(),
                'duraciones' => collect(DisponibilidadService::MODALIDADES)
                    ->map(fn ($modalidad) => $this->disponibilidad->duracion($modalidad))->all(),
                'limites' => $this->limitesHorarios(),
                'urls' => [
                    'citas' => route('panel.api.calendario.citas'),
                    'bloqueos' => route('panel.api.calendario.bloqueos'),
                ],
            ],
            'tieneHorarios' => $this->disponibilidad->tieneHorarios(),
            'abrirNuevaCita' => $peticion->session()->has('errors') && old('volver') === 'calendario',
        ] + $this->disponibilidad->datosFormularioCita());
    }

    public function citas(RangoCalendarioRequest $peticion): JsonResponse
    {
        $citas = Cita::query()
            ->with('paciente')
            ->whereDate('fecha', '>=', $peticion->desde()->toDateString())
            ->whereDate('fecha', '<', $peticion->hasta()->toDateString())
            ->orderBy('fecha')
            ->orderBy('hora_inicio')
            ->get();

        return response()->json($citas->map(fn (Cita $cita) => $this->evento($cita))->values());
    }

    public function bloqueos(RangoCalendarioRequest $peticion): JsonResponse
    {
        $tramos = $this->disponibilidad->tramosDeVacaciones($peticion->desde(), $peticion->hasta());

        return response()->json(array_map(fn (array $tramo) => [
            'start' => $tramo['inicio'],
            'end' => $tramo['fin'],
            'allDay' => true,
            'display' => 'background',
            'title' => $tramo['texto'],
            'classNames' => ['calendario__vacaciones', 'calendario__vacaciones--'.$tramo['tipo']],
            'extendedProps' => ['tipo' => 'vacaciones'],
        ], $tramos));
    }

    public function mover(MoverCitaRequest $peticion, Cita $cita): JsonResponse
    {
        $datos = $peticion->validated();

        if (! $this->esMovible($cita)) {
            return response()->json([
                'message' => 'Solo se pueden mover las citas pendientes o confirmadas que aún no han pasado.',
            ], 422);
        }

        $cita = $this->citas->mover($cita, $datos['fecha'], $datos['hora_inicio']);

        return response()->json([
            'mensaje' => 'Cita movida: '.$cita->descripcion.'.',
            'evento' => $this->evento($cita),
        ]);
    }

    private function evento(Cita $cita): array
    {
        $paciente = $cita->paciente;
        $fecha = $cita->fecha->toDateString();

        return [
            'id' => (string) $cita->id,
            'title' => $paciente?->nombre_completo ?? 'Paciente',
            'start' => "{$fecha}T{$cita->inicio}:00",
            'end' => "{$fecha}T{$cita->fin}:00",
            'editable' => $this->esMovible($cita),
            'durationEditable' => false,
            'classNames' => ['evento', 'evento--'.$cita->modalidad, 'evento--'.$cita->estado],
            'extendedProps' => [
                'tipo' => 'cita',
                'modalidad' => $cita->modalidad,
                'modalidadTexto' => Cita::MODALIDADES[$cita->modalidad]['texto'] ?? $cita->modalidad,
                'modalidadIcono' => Cita::MODALIDADES[$cita->modalidad]['icono'] ?? 'fa-regular fa-calendar',
                'modalidadBadge' => Cita::MODALIDADES[$cita->modalidad]['badge'] ?? 'neutro',
                'movible' => $this->esMovible($cita),
                'estado' => $cita->estado,
                'estadoTexto' => Cita::ESTADOS[$cita->estado]['texto'] ?? $cita->estado,
                'fechaLarga' => $cita->fecha_larga,
                'inicio' => $cita->inicio,
                'fin' => $cita->fin,
                'duracion' => DisponibilidadService::aMinutos($cita->fin) - DisponibilidadService::aMinutos($cita->inicio),
                'descripcion' => $cita->descripcion,
                'motivo' => $cita->motivo,
                'notas' => $cita->notas_internas,
                'origen' => $cita->origen === 'publica' ? 'Reservada desde tu web' : 'Apuntada por ti',
                'paciente' => $paciente ? [
                    'nombre' => $paciente->nombre_completo,
                    'iniciales' => $paciente->iniciales,
                    'telefono' => Telefono::formatear($paciente->telefono),
                    'llamar' => 'tel:'.Telefono::paraEnlace($paciente->telefono),
                    'whatsapp' => 'https://wa.me/'.Telefono::paraWhatsapp($paciente->telefono),
                    'email' => $paciente->email,
                    'ficha' => route('panel.pacientes.ver', $paciente),
                ] : null,
                'urls' => [
                    'ver' => route('panel.citas.ver', $cita),
                    'editar' => route('panel.citas.editar', ['cita' => $cita, 'volver' => 'calendario']),
                    'estado' => route('panel.citas.estado', $cita),
                    'eliminar' => route('panel.citas.eliminar', $cita),
                    'mover' => route('panel.api.calendario.mover', $cita),
                ],
            ],
        ];
    }

    private function esMovible(Cita $cita): bool
    {
        return in_array($cita->estado, self::ESTADOS_MOVIBLES, true)
            && Carbon::parse($cita->fecha->toDateString().' '.$cita->inicio)->isFuture();
    }

    /**
     * Horas visibles en las vistas Semana y Día: la franja configurada más amplia y cualquier cita
     * que quede fuera de ella (para que ninguna cita desaparezca del calendario).
     */
    private function limitesHorarios(): array
    {
        $inicios = [];
        $fines = [];

        foreach (DisponibilidadService::MODALIDADES as $modalidad) {
            $config = $this->disponibilidad->config($modalidad);
            $inicios[] = substr($config->hora_inicio, 0, 5);
            $fines[] = substr($config->hora_fin, 0, 5);
        }

        if ($primera = Cita::query()->min('hora_inicio')) {
            $inicios[] = substr($primera, 0, 5);
        }

        if ($ultima = Cita::query()->max('hora_fin')) {
            $fines[] = substr($ultima, 0, 5);
        }

        $minimo = intdiv(DisponibilidadService::aMinutos(min($inicios)), 60);
        $maximo = (int) ceil(DisponibilidadService::aMinutos(max($fines)) / 60);

        return [
            'inicio' => sprintf('%02d:00:00', max(0, $minimo - 1)),
            'fin' => sprintf('%02d:00:00', min(24, $maximo + 1)),
        ];
    }

    private function fechaValida(mixed $valor): ?Carbon
    {
        if (! is_string($valor) || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $valor)) {
            return null;
        }

        try {
            return Carbon::createFromFormat('Y-m-d', $valor)->startOfDay();
        } catch (\Throwable) {
            return null;
        }
    }
}
