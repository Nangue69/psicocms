<?php

namespace App\Services;

use App\Models\Cita;
use App\Models\DisponibilidadConfig;
use App\Models\DisponibilidadSlot;
use App\Models\PeriodoVacaciones;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * UNICA fuente de verdad de los huecos de disponibilidad.
 * La usan el formulario de citas del panel, el calendario (F5) y las reservas publicas (F17).
 * Nunca se recalculan huecos en ningun otro sitio.
 */
class DisponibilidadService
{
    public const MODALIDADES = ['online' => 'online', 'presencial' => 'presencial'];

    public const DIAS = [
        1 => 'Lunes', 2 => 'Martes', 3 => 'Miércoles', 4 => 'Jueves',
        5 => 'Viernes', 6 => 'Sábado', 7 => 'Domingo',
    ];

    public const DIAS_CORTOS = [1 => 'Lun', 2 => 'Mar', 3 => 'Mié', 4 => 'Jue', 5 => 'Vie', 6 => 'Sáb', 7 => 'Dom'];

    private const DIAS_PLURAL = [
        1 => 'lunes', 2 => 'martes', 3 => 'miércoles', 4 => 'jueves',
        5 => 'viernes', 6 => 'sábados', 7 => 'domingos',
    ];

    private array $configs = [];

    private array $slots = [];

    private array $citasPorFecha = [];

    private ?Collection $periodos = null;

    public function __construct(private AjustesService $ajustes) {}

    /* --- Configuracion ------------------------------------------------------ */

    public function config(string $modalidad): DisponibilidadConfig
    {
        return $this->configs[$modalidad] ??= DisponibilidadConfig::firstOrCreate(
            ['modalidad' => $modalidad],
            [
                'duracion_minutos' => 50,
                'descanso_activo' => false,
                'descanso_minutos' => 10,
                'hora_inicio' => '09:00:00',
                'hora_fin' => '20:00:00',
            ]
        );
    }

    /**
     * Minutos entre el inicio de un hueco y el siguiente: duracion + descanso (si esta activo).
     */
    public function paso(string $modalidad): int
    {
        return $this->config($modalidad)->paso;
    }

    public function duracion(string $modalidad): int
    {
        return $this->config($modalidad)->duracion_minutos;
    }

    /**
     * Horas de inicio posibles entre la entrada y la salida maxima. Una sesion solo cabe si
     * termina antes o justo a la hora de salida. El JS de la rejilla replica este calculo.
     */
    public static function calcularHoras(string $inicio, string $fin, int $duracion, int $paso): array
    {
        if ($duracion <= 0 || $paso <= 0) {
            return [];
        }

        $horas = [];
        $minuto = self::aMinutos($inicio);
        $limite = self::aMinutos($fin);

        while ($minuto + $duracion <= $limite) {
            $horas[] = self::aHora($minuto);
            $minuto += $paso;
        }

        return $horas;
    }

    /**
     * Lo que necesita el formulario de cita (pagina de alta/edicion y modal del calendario).
     */
    public function datosFormularioCita(): array
    {
        return [
            'duraciones' => collect(self::MODALIDADES)->map(fn ($modalidad) => $this->duracion($modalidad))->all(),
            'diasConHorario' => collect(self::MODALIDADES)->map(fn ($modalidad) => $this->diasConHorario($modalidad))->all(),
        ];
    }

    public function horasDelDia(string $modalidad): array
    {
        $config = $this->config($modalidad);

        return self::calcularHoras($config->hora_inicio, $config->hora_fin, $config->duracion_minutos, $config->paso);
    }

    /**
     * @return array<int, string[]> dia_semana (1-7) => ['09:00', '10:00', ...]
     */
    public function slotsMarcados(string $modalidad): array
    {
        return $this->slots[$modalidad] ??= DisponibilidadSlot::query()
            ->where('modalidad', $modalidad)
            ->orderBy('hora_inicio')
            ->get()
            ->groupBy('dia_semana')
            ->map(fn (Collection $grupo) => $grupo->map(fn ($slot) => substr($slot->hora_inicio, 0, 5))->values()->all())
            ->all();
    }

    public function rejillaSemanal(string $modalidad): array
    {
        return [
            'horas' => $this->horasDelDia($modalidad),
            'dias' => self::DIAS,
            'marcados' => $this->slotsMarcados($modalidad),
        ];
    }

    public function tieneHorarios(?string $modalidad = null): bool
    {
        $modalidades = $modalidad ? [$modalidad] : array_keys(self::MODALIDADES);

        foreach ($modalidades as $actual) {
            if (collect($this->slotsMarcados($actual))->flatten()->isNotEmpty()) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return int[] dias de la semana con al menos un hueco marcado
     */
    public function diasConHorario(string $modalidad): array
    {
        return collect($this->slotsMarcados($modalidad))->filter()->keys()->map(fn ($dia) => (int) $dia)->values()->all();
    }

    /**
     * Resumen para la tarjeta del inicio: primera hora de inicio y ultima hora de fin de cada dia.
     */
    public function resumenSemanal(): array
    {
        $resumen = [];

        foreach (self::DIAS as $numero => $nombre) {
            $fila = ['dia' => $nombre, 'corto' => self::DIAS_CORTOS[$numero]];

            foreach (array_keys(self::MODALIDADES) as $modalidad) {
                $horas = $this->slotsMarcados($modalidad)[$numero] ?? [];
                $fila[$modalidad] = $horas
                    ? reset($horas).' – '.$this->horaFin(end($horas), $modalidad)
                    : null;
            }

            $resumen[] = $fila;
        }

        return $resumen;
    }

    /**
     * Horas con consulta de cada dia de la semana (online y presencial juntas, tramos solapados
     * fusionados). El calendario sombrea todo lo que queda fuera.
     *
     * @return array<int, array{dia: int, inicio: string, fin: string}>
     */
    public function franjasSemanales(): array
    {
        $franjas = [];

        foreach (array_keys(self::DIAS) as $dia) {
            $tramos = [];

            foreach (array_keys(self::MODALIDADES) as $modalidad) {
                foreach ($this->slotsMarcados($modalidad)[$dia] ?? [] as $hora) {
                    $tramos[] = [self::aMinutos($hora), self::aMinutos($hora) + $this->duracion($modalidad)];
                }
            }

            usort($tramos, fn ($a, $b) => $a[0] <=> $b[0]);
            $fusionados = [];

            foreach ($tramos as [$inicio, $fin]) {
                $ultimo = count($fusionados) - 1;

                if ($ultimo >= 0 && $inicio <= $fusionados[$ultimo][1]) {
                    $fusionados[$ultimo][1] = max($fusionados[$ultimo][1], $fin);
                } else {
                    $fusionados[] = [$inicio, $fin];
                }
            }

            foreach ($fusionados as [$inicio, $fin]) {
                $franjas[] = ['dia' => $dia, 'inicio' => self::aHora($inicio), 'fin' => self::aHora(min($fin, 24 * 60))];
            }
        }

        return $franjas;
    }

    /* --- Vacaciones ----------------------------------------------------------- */

    /**
     * Modo vacaciones vigente. Con fecha de vuelta, deja de aplicarse solo al llegar ese dia.
     */
    public function modoVacaciones(): bool
    {
        if (! $this->ajustes->booleano('modo_vacaciones')) {
            return false;
        }

        $vuelta = $this->vueltaDeVacaciones();

        return $vuelta === null || $vuelta->gt(today());
    }

    /**
     * Primer dia en que se vuelve a atender (y a reservar). Null = pausa sin fecha de fin.
     */
    public function vueltaDeVacaciones(): ?Carbon
    {
        $valor = $this->ajustes->obtener('modo_vacaciones_hasta');

        if (! $valor) {
            return null;
        }

        try {
            return Carbon::createFromFormat('Y-m-d', $valor)->startOfDay();
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Sin fecha de vuelta bloquea todo; con fecha, solo los dias anteriores a la vuelta.
     */
    public function modoVacacionesBloquea(Carbon $fecha): bool
    {
        if (! $this->modoVacaciones()) {
            return false;
        }

        $vuelta = $this->vueltaDeVacaciones();

        return $vuelta === null || $fecha->copy()->startOfDay()->lt($vuelta);
    }

    public function periodos(): Collection
    {
        return $this->periodos ??= PeriodoVacaciones::query()->orderBy('fecha_inicio')->get();
    }

    public function periodoEn(Carbon $fecha): ?PeriodoVacaciones
    {
        $dia = $fecha->toDateString();

        return $this->periodos()->first(
            fn (PeriodoVacaciones $periodo) => $dia >= $periodo->fecha_inicio->toDateString()
                && $dia <= $periodo->fecha_fin->toDateString()
        );
    }

    public function periodoEnCurso(): ?PeriodoVacaciones
    {
        return $this->periodoEn(today());
    }

    /**
     * Tramos de dias seguidos de vacaciones (modo vacaciones o periodo) dentro de un rango.
     *
     * @return array<int, array{inicio: string, fin: string, tipo: string, texto: string}> fin exclusivo
     */
    public function tramosDeVacaciones(Carbon $desde, Carbon $hasta): array
    {
        $tramos = [];
        $actual = null;

        for ($dia = $desde->copy()->startOfDay(); $dia->lt($hasta); $dia->addDay()) {
            $tipo = match (true) {
                $this->modoVacacionesBloquea($dia) => 'modo_vacaciones',
                $this->periodoEn($dia) !== null => 'periodo_vacaciones',
                default => null,
            };

            if ($actual && $actual['tipo'] === $tipo) {
                $actual['fin'] = $dia->copy()->addDay()->toDateString();
                continue;
            }

            if ($actual) {
                $tramos[] = $actual;
            }

            $actual = $tipo ? [
                'inicio' => $dia->toDateString(),
                'fin' => $dia->copy()->addDay()->toDateString(),
                'tipo' => $tipo,
                'texto' => $tipo === 'modo_vacaciones' ? 'Modo vacaciones' : ($this->periodoEn($dia)->motivo ?: 'Vacaciones'),
            ] : null;
        }

        if ($actual) {
            $tramos[] = $actual;
        }

        return $tramos;
    }

    /* --- Huecos ---------------------------------------------------------------- */

    /**
     * @return string|null 'modo_vacaciones' | 'periodo_vacaciones' | 'pasado' | 'sin_disponibilidad' | null
     */
    public function diaBloqueado(Carbon $fecha, ?string $modalidad = null): ?string
    {
        if ($this->modoVacacionesBloquea($fecha)) {
            return 'modo_vacaciones';
        }

        if ($this->periodoEn($fecha)) {
            return 'periodo_vacaciones';
        }

        if ($fecha->copy()->startOfDay()->lt(today())) {
            return 'pasado';
        }

        if ($modalidad && empty($this->slotsMarcados($modalidad)[$fecha->dayOfWeekIso] ?? [])) {
            return 'sin_disponibilidad';
        }

        return null;
    }

    /**
     * @return array<int, array{hora: string, fin: string, libre: bool, motivo: ?string}>
     */
    public function huecosDelDia(Carbon $fecha, string $modalidad, ?int $citaExcluida = null): array
    {
        if ($this->diaBloqueado($fecha, $modalidad)) {
            return [];
        }

        $citas = $this->citasDelDia($fecha, $citaExcluida);
        $horaActual = now()->format('H:i');

        return collect($this->slotsMarcados($modalidad)[$fecha->dayOfWeekIso] ?? [])
            ->map(function (string $hora) use ($fecha, $modalidad, $citas, $horaActual) {
                $fin = $this->horaFin($hora, $modalidad);
                $motivo = null;

                if ($fecha->isToday() && $hora <= $horaActual) {
                    $motivo = 'pasado';
                } elseif ($this->primerSolape($citas, $hora, $fin)) {
                    $motivo = 'ocupado';
                }

                return ['hora' => $hora, 'fin' => $fin, 'libre' => $motivo === null, 'motivo' => $motivo];
            })
            ->values()
            ->all();
    }

    public function estaLibre(Carbon $fecha, string $hora, string $modalidad, ?int $citaExcluida = null): bool
    {
        return $this->motivoNoDisponible($fecha, $hora, $modalidad, $citaExcluida) === null;
    }

    /**
     * Explicacion en lenguaje llano de por que no se puede dar cita en ese hueco (o null si se puede).
     */
    public function motivoNoDisponible(Carbon $fecha, string $hora, string $modalidad, ?int $citaExcluida = null): ?string
    {
        $hora = substr($hora, 0, 5);
        $bloqueo = $this->diaBloqueado($fecha, $modalidad);

        if ($bloqueo) {
            return $this->textoBloqueo($bloqueo, $fecha, $modalidad);
        }

        if (! in_array($hora, $this->slotsMarcados($modalidad)[$fecha->dayOfWeekIso] ?? [], true)) {
            return "Las {$hora} no está entre tus horas {$modalidad} de los ".self::DIAS_PLURAL[$fecha->dayOfWeekIso]
                .'. Elige uno de los huecos disponibles.';
        }

        if ($fecha->isToday() && $hora <= now()->format('H:i')) {
            return 'Esa hora de hoy ya ha pasado.';
        }

        $choque = $this->primerSolape($this->citasDelDia($fecha, $citaExcluida), $hora, $this->horaFin($hora, $modalidad));

        if ($choque) {
            $nombre = $choque->paciente?->nombre_completo ?: 'otra persona';

            return "Ese hueco se solapa con la cita de {$nombre} ({$choque->inicio}–{$choque->fin}).";
        }

        return null;
    }

    public function textoBloqueo(string $motivo, Carbon $fecha, ?string $modalidad = null): string
    {
        $vuelta = $this->vueltaDeVacaciones();

        return match ($motivo) {
            'modo_vacaciones' => $vuelta
                ? 'Estás de vacaciones y vuelves a atender el '.$vuelta->translatedFormat('l j \d\e F')
                    .'. Elige un día a partir de esa fecha.'
                : 'Tienes activado el modo vacaciones sin fecha de vuelta, así que no se pueden dar citas nuevas. '
                    .'Puedes ponerle fecha de vuelta o desactivarlo en Disponibilidad.',
            'periodo_vacaciones' => $this->textoPeriodo($this->periodoEn($fecha)),
            'pasado' => 'Esa fecha ya ha pasado.',
            'sin_disponibilidad' => 'No tienes horario '.($modalidad ?? '').' los '.self::DIAS_PLURAL[$fecha->dayOfWeekIso]
                .'. Puedes añadirlo en Disponibilidad.',
            default => 'Ese día no está disponible.',
        };
    }

    /**
     * Dias no reservables de un rango (para pintar calendarios de un vistazo).
     *
     * @return array<string, string> 'Y-m-d' => 'modo_vacaciones' | 'periodo_vacaciones' | 'pasado' | 'sin_disponibilidad' | 'completo'
     */
    public function diasBloqueadosEnRango(Carbon $desde, Carbon $hasta, string $modalidad): array
    {
        $this->precargarCitas($desde, $hasta);
        $bloqueados = [];

        for ($dia = $desde->copy()->startOfDay(); $dia->lte($hasta); $dia->addDay()) {
            $motivo = $this->diaBloqueado($dia, $modalidad);

            if (! $motivo && ! collect($this->huecosDelDia($dia, $modalidad))->contains('libre', true)) {
                $motivo = 'completo';
            }

            if ($motivo) {
                $bloqueados[$dia->toDateString()] = $motivo;
            }
        }

        return $bloqueados;
    }

    /**
     * Primer dia, desde $desde (incluido, nunca antes de hoy), con al menos un hueco libre.
     */
    public function proximoDiaReservable(Carbon $desde, string $modalidad, int $diasMaximos = 120): ?Carbon
    {
        if (! $this->tieneHorarios($modalidad)) {
            return null;
        }

        $inicio = $desde->copy()->startOfDay()->max(today());
        $fin = $inicio->copy()->addDays($diasMaximos);
        $this->precargarCitas($inicio, $fin);

        for ($dia = $inicio->copy(); $dia->lte($fin); $dia->addDay()) {
            if (collect($this->huecosDelDia($dia, $modalidad))->contains('libre', true)) {
                return $dia->copy();
            }
        }

        return null;
    }

    public function horaFin(string $hora, string $modalidad): string
    {
        return self::aHora(self::aMinutos($hora) + $this->duracion($modalidad));
    }

    /* --- Guardado de la configuracion semanal ------------------------------------ */

    /**
     * Guarda la configuracion de una modalidad y su rejilla en una sola transaccion.
     *
     * @return array{cambio_ritmo: bool, descartados: int, huecos: int}
     */
    public function guardarConfiguracion(string $modalidad, array $datos, array $slots): array
    {
        return DB::transaction(function () use ($modalidad, $datos, $slots) {
            $config = $this->config($modalidad);
            $marcadosAntes = collect($this->slotsMarcados($modalidad));

            $descansoActivo = (bool) $datos['descanso_activo'];
            $descansoMinutos = $descansoActivo ? (int) $datos['descanso_minutos'] : $config->descanso_minutos;

            $cambioRitmo = (int) $config->duracion_minutos !== (int) $datos['duracion_minutos']
                || (bool) $config->descanso_activo !== $descansoActivo
                || ($descansoActivo && (int) $config->descanso_minutos !== $descansoMinutos)
                || substr($config->hora_inicio, 0, 5) !== $datos['hora_inicio']
                || substr($config->hora_fin, 0, 5) !== $datos['hora_fin'];

            $config->fill([
                'duracion_minutos' => (int) $datos['duracion_minutos'],
                'descanso_activo' => $descansoActivo,
                'descanso_minutos' => $descansoMinutos,
                'hora_inicio' => $datos['hora_inicio'].':00',
                'hora_fin' => $datos['hora_fin'].':00',
                'requiere_reconfiguracion' => $cambioRitmo,
            ])->save();

            $validas = self::calcularHoras($datos['hora_inicio'], $datos['hora_fin'], $config->duracion_minutos, $config->paso);

            $nuevos = [];
            foreach (self::DIAS as $dia => $nombre) {
                foreach (array_unique($slots[$dia] ?? []) as $hora) {
                    $hora = substr((string) $hora, 0, 5);
                    if (in_array($hora, $validas, true)) {
                        $nuevos[] = ['modalidad' => $modalidad, 'dia_semana' => $dia, 'hora_inicio' => $hora.':00'];
                    }
                }
            }

            $descartados = $marcadosAntes
                ->flatMap(fn (array $horas, $dia) => array_map(fn ($hora) => $dia.'|'.$hora, $horas))
                ->reject(fn ($clave) => in_array(explode('|', $clave)[1], $validas, true))
                ->count();

            DisponibilidadSlot::query()->where('modalidad', $modalidad)->delete();

            $ahora = now();
            DisponibilidadSlot::query()->insert(array_map(
                fn ($fila) => $fila + ['created_at' => $ahora, 'updated_at' => $ahora],
                $nuevos
            ));

            $this->olvidar();

            return ['cambio_ritmo' => $cambioRitmo, 'descartados' => $cambioRitmo ? $descartados : 0, 'huecos' => count($nuevos)];
        });
    }

    public function confirmarHuecos(string $modalidad): void
    {
        $this->config($modalidad)->update(['requiere_reconfiguracion' => false]);
    }

    public function modalidadesPorReconfigurar(): array
    {
        return array_values(array_filter(
            array_keys(self::MODALIDADES),
            fn ($modalidad) => $this->config($modalidad)->requiere_reconfiguracion
        ));
    }

    /**
     * Vacia las caches internas (tras guardar, o antes de revalidar dentro de una transaccion).
     */
    public function olvidar(): void
    {
        $this->configs = [];
        $this->slots = [];
        $this->citasPorFecha = [];
        $this->periodos = null;
    }

    /* --- Apoyo ------------------------------------------------------------------------ */

    private function citasDelDia(Carbon $fecha, ?int $citaExcluida): Collection
    {
        $clave = $fecha->toDateString();

        $this->citasPorFecha[$clave] ??= Cita::query()
            ->with('paciente:id,nombre,apellidos')
            ->whereDate('fecha', $clave)
            ->where('estado', '!=', 'cancelada')
            ->get(['id', 'paciente_id', 'fecha', 'hora_inicio', 'hora_fin']);

        return $citaExcluida
            ? $this->citasPorFecha[$clave]->reject(fn (Cita $cita) => $cita->id === $citaExcluida)
            : $this->citasPorFecha[$clave];
    }

    private function precargarCitas(Carbon $desde, Carbon $hasta): void
    {
        $citas = Cita::query()
            ->with('paciente:id,nombre,apellidos')
            ->whereDate('fecha', '>=', $desde->toDateString())
            ->whereDate('fecha', '<=', $hasta->toDateString())
            ->where('estado', '!=', 'cancelada')
            ->get(['id', 'paciente_id', 'fecha', 'hora_inicio', 'hora_fin'])
            ->groupBy(fn (Cita $cita) => $cita->fecha->toDateString());

        for ($dia = $desde->copy()->startOfDay(); $dia->lte($hasta); $dia->addDay()) {
            $this->citasPorFecha[$dia->toDateString()] = $citas->get($dia->toDateString(), collect());
        }
    }

    private function primerSolape(Collection $citas, string $inicio, string $fin): ?Cita
    {
        return $citas->first(
            fn (Cita $cita) => $inicio < substr($cita->hora_fin, 0, 5) && $fin > substr($cita->hora_inicio, 0, 5)
        );
    }

    private function textoPeriodo(?PeriodoVacaciones $periodo): string
    {
        if (! $periodo) {
            return 'Ese día estás de vacaciones.';
        }

        return 'Ese día estás de vacaciones (del '.$periodo->fecha_inicio->translatedFormat('j \d\e F')
            .' al '.$periodo->fecha_fin->translatedFormat('j \d\e F').').';
    }

    public static function aMinutos(string $hora): int
    {
        [$h, $m] = array_map('intval', explode(':', $hora));

        return $h * 60 + $m;
    }

    public static function aHora(int $minutos): string
    {
        return sprintf('%02d:%02d', intdiv($minutos, 60), $minutos % 60);
    }
}
