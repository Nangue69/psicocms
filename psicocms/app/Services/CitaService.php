<?php

namespace App\Services;

use App\Models\Cita;
use App\Models\Paciente;
use App\Support\Telefono;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CitaService
{
    public function __construct(private DisponibilidadService $disponibilidad) {}

    /**
     * Crea o actualiza una cita. Si cambia el hueco, lo revalida dentro de una transaccion con las
     * citas de ese dia bloqueadas, para que dos altas simultaneas no puedan ocupar el mismo hueco.
     */
    public function guardar(array $datos, ?Cita $cita = null, string $origen = 'manual'): Cita
    {
        return DB::transaction(function () use ($datos, $cita, $origen) {
            $cambiaHueco = $this->cambiaHueco($datos, $cita);

            if ($cambiaHueco) {
                $this->comprobarHueco($datos['fecha'], $datos['hora_inicio'], $datos['modalidad'], $cita?->id);
            }

            $paciente = $this->resolverPaciente($datos);
            $cita ??= new Cita(['origen' => $origen]);

            $cita->fill([
                'paciente_id' => $paciente->id,
                'fecha' => $datos['fecha'],
                'hora_inicio' => $datos['hora_inicio'].':00',
                'modalidad' => $datos['modalidad'],
                'estado' => $datos['estado'],
                'motivo' => $datos['motivo'] ?? null,
                'notas_internas' => $datos['notas_internas'] ?? null,
            ]);

            if ($cambiaHueco || ! $cita->hora_fin) {
                $cita->hora_fin = $this->disponibilidad->horaFin($datos['hora_inicio'], $datos['modalidad']).':00';
            }

            $cita->save();

            return $cita->load('paciente');
        });
    }

    /**
     * Cambia una cita de dia u hora (arrastrarla en el calendario) con la misma revalidacion que guardar().
     * La duracion no cambia: siempre es la configurada para su modalidad.
     */
    public function mover(Cita $cita, string $fecha, string $hora): Cita
    {
        return DB::transaction(function () use ($cita, $fecha, $hora) {
            $this->comprobarHueco($fecha, $hora, $cita->modalidad, $cita->id);

            $cita->update([
                'fecha' => $fecha,
                'hora_inicio' => $hora.':00',
                'hora_fin' => $this->disponibilidad->horaFin($hora, $cita->modalidad).':00',
            ]);

            return $cita->load('paciente');
        });
    }

    /**
     * Bloquea las citas del dia y comprueba el hueco. Debe llamarse dentro de una transaccion.
     */
    private function comprobarHueco(string $fecha, string $hora, string $modalidad, ?int $citaExcluida): void
    {
        Cita::query()->whereDate('fecha', $fecha)->lockForUpdate()->get(['id']);
        $this->disponibilidad->olvidar();

        $motivo = $this->disponibilidad->motivoNoDisponible(
            Carbon::createFromFormat('Y-m-d', $fecha)->startOfDay(),
            $hora,
            $modalidad,
            $citaExcluida
        );

        if ($motivo) {
            throw ValidationException::withMessages(['hora_inicio' => $motivo]);
        }
    }

    public function cambiaHueco(array $datos, ?Cita $cita): bool
    {
        if (! $cita) {
            return true;
        }

        return $cita->fecha->toDateString() !== ($datos['fecha'] ?? null)
            || $cita->inicio !== substr((string) ($datos['hora_inicio'] ?? ''), 0, 5)
            || $cita->modalidad !== ($datos['modalidad'] ?? null);
    }

    /**
     * Si el telefono ya pertenece a otra persona con otro nombre, devuelve ese nombre (para avisar).
     */
    public function titularDistinto(array $datos, Cita $cita): ?string
    {
        $escrito = mb_strtolower(trim(($datos['nombre'] ?? '').' '.($datos['apellidos'] ?? '')));
        $titular = $cita->paciente?->nombre_completo;

        return $titular && mb_strtolower($titular) !== $escrito ? $titular : null;
    }

    /**
     * El telefono identifica al paciente: si ya existe se reutiliza TAL CUAL (nunca se renombra desde
     * una cita, para no cambiar el nombre de todas sus citas); si estaba borrado se recupera; si no
     * existe se crea. La edicion de sus datos es cosa de su ficha (FASE 7).
     */
    private function resolverPaciente(array $datos): Paciente
    {
        $telefono = Telefono::normalizar($datos['telefono']);
        $paciente = Paciente::withTrashed()->where('telefono', $telefono)->first();

        // El buscador de pacientes (F7) manda su id, pero el telefono sigue siendo el identificador:
        // si se ha cambiado a mano, gana el telefono escrito.
        if (! $paciente && ! empty($datos['paciente_id'])) {
            $elegido = Paciente::withTrashed()->find($datos['paciente_id']);
            $paciente = $elegido && $elegido->telefono === $telefono ? $elegido : null;
        }

        if (! $paciente) {
            return Paciente::create([
                'telefono' => $telefono,
                'nombre' => $datos['nombre'],
                'apellidos' => $datos['apellidos'] ?? null,
                'email' => $datos['email'] ?? null,
                'motivo_principal' => $datos['motivo'] ?? null,
                'estado' => 'activo',
            ]);
        }

        if ($paciente->trashed()) {
            $paciente->restore();
        }

        // El email solo se rellena si la ficha no tenia ninguno: nunca se sobrescribe el guardado.
        if (! $paciente->email && ! empty($datos['email'])) {
            $paciente->update(['email' => $datos['email']]);
        }

        return $paciente;
    }
}
