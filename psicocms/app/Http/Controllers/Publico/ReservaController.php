<?php

namespace App\Http\Controllers\Publico;

use App\Http\Controllers\Controller;
use App\Http\Requests\Publico\ReservarCitaRequest;
use App\Mail\NuevaCitaReservada;
use App\Models\Cita;
use App\Services\AjustesService;
use App\Services\CitaService;
use App\Services\CorreoService;
use App\Services\DisponibilidadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\ValidationException;

/**
 * Reservas desde la web. Los huecos y la validacion salen de DisponibilidadService y CitaService,
 * los mismos que usa el panel: aqui no se recalcula nada.
 */
class ReservaController extends Controller
{
    private const MESES_VISIBLES = 4;

    public function __construct(
        private DisponibilidadService $disponibilidad,
        private CitaService $citas,
        private CorreoService $correo,
        private AjustesService $ajustes,
    ) {}

    /** Dias del mes que no se pueden reservar, para pintar el calendario de una vez. */
    public function mes(Request $peticion): JsonResponse
    {
        $modalidad = $this->modalidad($peticion);
        $mes = $this->mesPedido($peticion);

        $desde = $mes->copy()->startOfMonth()->max(today());
        $hasta = $mes->copy()->endOfMonth();

        return response()->json([
            'mes' => $mes->format('Y-m'),
            'etiqueta' => ucfirst($mes->translatedFormat('F \d\e Y')),
            'primerDia' => $mes->copy()->startOfMonth()->dayOfWeekIso,
            'dias' => $mes->daysInMonth,
            'hoy' => today()->toDateString(),
            'minimo' => today()->format('Y-m'),
            'maximo' => today()->addMonths(self::MESES_VISIBLES)->format('Y-m'),
            'bloqueados' => $desde->lte($hasta)
                ? $this->disponibilidad->diasBloqueadosEnRango($desde, $hasta, $modalidad)
                : [],
        ]);
    }

    /** Huecos de un dia concreto. */
    public function dia(Request $peticion): JsonResponse
    {
        $modalidad = $this->modalidad($peticion);
        $fecha = $this->fechaPedida($peticion);
        $bloqueo = $this->disponibilidad->diaBloqueado($fecha, $modalidad);

        return response()->json([
            'fecha' => $fecha->toDateString(),
            'etiqueta' => ucfirst($fecha->translatedFormat('l j \d\e F')),
            'bloqueo' => $bloqueo ? $this->enPalabrasDePaciente($bloqueo, $fecha) : null,
            'duracion' => $this->disponibilidad->duracion($modalidad),
            'huecos' => $this->disponibilidad->huecosDelDia($fecha, $modalidad),
        ]);
    }

    /**
     * Los textos de DisponibilidadService estan escritos para el panel («añádelo en Disponibilidad»).
     * Quien lee esto es un paciente, asi que se le cuenta lo justo y en su idioma.
     */
    private function enPalabrasDePaciente(string $motivo, Carbon $fecha): string
    {
        $dia = $fecha->translatedFormat('l j \d\e F');

        return match ($motivo) {
            'modo_vacaciones', 'periodo_vacaciones' => 'Esos días estoy de vacaciones. Elige otra fecha y nos vemos a la vuelta.',
            'sin_disponibilidad' => "No paso consulta el {$dia}. Prueba con otro día.",
            'completo' => "El {$dia} está completo. Prueba con otro día.",
            default => "El {$dia} no hay huecos libres. Prueba con otro día.",
        };
    }

    public function reservar(ReservarCitaRequest $peticion): JsonResponse
    {
        try {
            $cita = $this->citas->guardar([
                'fecha' => $peticion->input('fecha'),
                'hora_inicio' => $peticion->input('hora'),
                'modalidad' => $peticion->input('modalidad'),
                'estado' => 'pendiente',
                'nombre' => $peticion->input('nombre'),
                'telefono' => $peticion->input('telefono'),
                'motivo' => $peticion->input('motivo'),
            ], null, 'publica');
        } catch (ValidationException $error) {
            // El hueco se ha ocupado mientras rellenaba el formulario. El motivo que da el panel
            // nombra a la otra persona, asi que aqui nunca se repite: solo se dice que ya no esta libre.
            Log::info('Reserva rechazada por hueco ocupado: '.$error->validator->errors()->first());

            return response()->json([
                'ok' => false,
                'motivo' => 'Vaya, acaban de quedarse con ese hueco. Elige otro y lo intentamos de nuevo.',
                'refrescar' => true,
            ], 409);
        }

        $this->avisarPorCorreo($cita);

        return response()->json(['ok' => true, 'cita' => $this->resumen($cita)]);
    }

    /** Fichero para añadir la cita a Apple Calendar, Outlook y demas. */
    public function ics(Cita $cita): Response
    {
        $inicio = $this->momento($cita, $cita->inicio);
        $fin = $this->momento($cita, substr((string) $cita->hora_fin, 0, 5));
        $nombre = (string) $this->ajustes->obtener('psicologa_nombre_publico', 'Tu psicóloga');

        $lineas = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//PsicoCMS//ES',
            'CALSCALE:GREGORIAN',
            'BEGIN:VEVENT',
            'UID:cita-'.$cita->id.'@'.parse_url(config('app.url'), PHP_URL_HOST),
            'DTSTAMP:'.now()->utc()->format('Ymd\THis\Z'),
            'DTSTART:'.$inicio->utc()->format('Ymd\THis\Z'),
            'DTEND:'.$fin->utc()->format('Ymd\THis\Z'),
            'SUMMARY:'.$this->escaparIcs($this->tituloEvento($nombre, $cita)),
            'DESCRIPTION:'.$this->escaparIcs($this->descripcionEvento($cita)),
            'LOCATION:'.$this->escaparIcs($this->lugar($cita)),
            'END:VEVENT',
            'END:VCALENDAR',
        ];

        return response(implode("\r\n", $lineas)."\r\n")
            ->header('Content-Type', 'text/calendar; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="cita.ics"');
    }

    /**
     * Un fallo de correo nunca puede tumbar una reserva ya guardada: se apunta en el log y se sigue.
     */
    private function avisarPorCorreo(Cita $cita): void
    {
        if (! $this->correo->avisaDeNuevasCitas()) {
            return;
        }

        $destinatario = $this->correo->destinatario();

        if (! $destinatario) {
            return;
        }

        try {
            $this->correo->enviar($destinatario, new NuevaCitaReservada($cita->load('paciente')));
        } catch (\Throwable $error) {
            Log::error('No se ha podido avisar de la cita '.$cita->id.': '.$error->getMessage());
        }
    }

    private function resumen(Cita $cita): array
    {
        $inicio = $this->momento($cita, $cita->inicio);
        $fin = $this->momento($cita, substr((string) $cita->hora_fin, 0, 5));
        $nombre = (string) $this->ajustes->obtener('psicologa_nombre_publico', 'Tu psicóloga');

        return [
            'fecha' => ucfirst($cita->fecha->translatedFormat('l j \d\e F \d\e Y')),
            'hora' => $cita->inicio.' – '.substr((string) $cita->hora_fin, 0, 5),
            'modalidad' => $cita->modalidad === 'online' ? 'Sesión online' : 'Sesión en consulta',
            'lugar' => $this->lugar($cita),
            'google' => 'https://calendar.google.com/calendar/render?'.http_build_query([
                'action' => 'TEMPLATE',
                'text' => $this->tituloEvento($nombre, $cita),
                'dates' => $inicio->utc()->format('Ymd\THis\Z').'/'.$fin->utc()->format('Ymd\THis\Z'),
                'details' => $this->descripcionEvento($cita),
                'location' => $this->lugar($cita),
            ]),
            // Enlace firmado y de corta vida: nadie puede adivinar la cita de otra persona
            'ics' => URL::temporarySignedRoute('publico.cita.ics', now()->addHours(2), ['cita' => $cita->id]),
        ];
    }

    private function tituloEvento(string $nombre, Cita $cita): string
    {
        return ($cita->modalidad === 'online' ? 'Sesión online con ' : 'Sesión con ').$nombre;
    }

    private function descripcionEvento(Cita $cita): string
    {
        $telefono = (string) $this->ajustes->obtener('telefono_citas');

        return trim('Cita reservada desde la web.'
            .($cita->motivo ? ' Motivo: '.$cita->motivo.'.' : '')
            .($telefono ? ' Teléfono de contacto: '.$telefono.'.' : ''));
    }

    private function lugar(Cita $cita): string
    {
        if ($cita->modalidad === 'online') {
            return 'Sesión online';
        }

        return trim(implode(', ', array_filter([
            (string) $this->ajustes->obtener('direccion'),
            trim((string) $this->ajustes->obtener('codigo_postal').' '.(string) $this->ajustes->obtener('ciudad')),
        ]))) ?: 'En consulta';
    }

    private function momento(Cita $cita, string $hora): Carbon
    {
        return Carbon::createFromFormat('Y-m-d H:i', $cita->fecha->toDateString().' '.$hora);
    }

    private function escaparIcs(string $texto): string
    {
        return str_replace(["\\", "\n", ',', ';'], ['\\\\', '\\n', '\\,', '\\;'], $texto);
    }

    private function modalidad(Request $peticion): string
    {
        $modalidad = (string) $peticion->query('modalidad');

        abort_unless(in_array($modalidad, ['online', 'presencial'], true), 404);

        return $modalidad;
    }

    private function mesPedido(Request $peticion): Carbon
    {
        $mes = (string) $peticion->query('mes');
        $fecha = preg_match('/^\d{4}-\d{2}$/', $mes)
            ? Carbon::createFromFormat('Y-m-d', $mes.'-01')
            : today();

        $limite = today()->addMonths(self::MESES_VISIBLES);

        return $fecha->startOfMonth()->max(today()->startOfMonth())->min($limite->startOfMonth());
    }

    private function fechaPedida(Request $peticion): Carbon
    {
        $fecha = (string) $peticion->query('fecha');

        abort_unless(preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha) === 1, 404);

        return Carbon::createFromFormat('Y-m-d', $fecha)->startOfDay();
    }
}
