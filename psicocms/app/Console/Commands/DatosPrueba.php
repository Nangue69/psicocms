<?php

namespace App\Console\Commands;

use App\Models\Cita;
use App\Models\Paciente;
use App\Services\DisponibilidadService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Carga (o borra) pacientes y citas de prueba para ver el panel con datos.
 * Todo lo que crea queda marcado con un email @demo.psicocms, para poder borrarlo sin tocar nada real.
 */
class DatosPrueba extends Command
{
    protected $signature = 'psicocms:datos-prueba {--borrar : Elimina los datos de prueba}';

    protected $description = 'Carga o elimina pacientes y citas de prueba en el panel';

    private const DOMINIO = '@demo.psicocms';

    private const PACIENTES = [
        ['Lucía', 'Martín Pérez'], ['Carlos', 'Ruiz Gómez'], ['Elena', 'Vargas Soto'], ['Andrea', 'Torres Díaz'],
        ['Miguel', 'Rojas León'], ['Sofía', 'Navarro Gil'], ['Javier', 'Moreno Ortega'], ['Paula', 'Castro Ramos'],
    ];

    // [dias desde hoy, hora, modalidad, estado]
    private const CITAS = [
        [-12, '10:00', 'presencial', 'completada'], [-10, '17:00', 'online', 'completada'],
        [-8, '11:00', 'presencial', 'no_asistio'], [-6, '09:00', 'online', 'completada'],
        [-5, '12:00', 'presencial', 'completada'], [-3, '16:00', 'online', 'cancelada'],
        [-2, '10:00', 'online', 'completada'], [-1, '18:00', 'presencial', 'completada'],
        [0, '10:00', 'presencial', 'confirmada'], [0, '12:00', 'online', 'confirmada'], [0, '17:00', 'online', 'pendiente'],
        [1, '09:00', 'online', 'confirmada'], [1, '11:00', 'presencial', 'pendiente'],
        [2, '16:00', 'presencial', 'confirmada'], [3, '10:00', 'online', 'pendiente'],
        [5, '12:00', 'presencial', 'confirmada'], [7, '09:00', 'online', 'confirmada'],
        [8, '17:00', 'presencial', 'pendiente'], [10, '11:00', 'online', 'confirmada'],
        [12, '16:00', 'presencial', 'confirmada'], [14, '10:00', 'online', 'pendiente'],
    ];

    public function handle(DisponibilidadService $disponibilidad): int
    {
        if ($this->option('borrar')) {
            return $this->borrar();
        }

        if (Paciente::withTrashed()->where('email', 'like', '%'.self::DOMINIO)->exists()) {
            $this->warn('Ya hay datos de prueba cargados. Bórralos antes con: php artisan psicocms:datos-prueba --borrar');

            return self::FAILURE;
        }

        DB::transaction(function () use ($disponibilidad) {
            $pacientes = collect(self::PACIENTES)->map(fn (array $datos, int $i) => Paciente::create([
                'nombre' => $datos[0],
                'apellidos' => $datos[1],
                'telefono' => '6000000'.str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT),
                'email' => strtolower($datos[0]).($i + 1).self::DOMINIO,
                'estado' => 'activo',
                'notas' => 'Paciente de prueba: se puede borrar con php artisan psicocms:datos-prueba --borrar',
            ]));

            foreach (self::CITAS as $indice => [$dias, $hora, $modalidad, $estado]) {
                Cita::create([
                    'paciente_id' => $pacientes[$indice % $pacientes->count()]->id,
                    'fecha' => today()->addDays($dias)->toDateString(),
                    'hora_inicio' => $hora.':00',
                    'hora_fin' => $disponibilidad->horaFin($hora, $modalidad).':00',
                    'modalidad' => $modalidad,
                    'estado' => $estado,
                    'motivo' => $indice % 3 === 0 ? 'Primera visita' : 'Sesión de seguimiento',
                    'origen' => $indice % 2 === 0 ? 'publica' : 'manual',
                ]);
            }
        });

        $this->info('Datos de prueba cargados: '.count(self::PACIENTES).' pacientes y '.count(self::CITAS).' citas.');
        $this->line('Para borrarlos: php artisan psicocms:datos-prueba --borrar');

        return self::SUCCESS;
    }

    private function borrar(): int
    {
        $pacientes = Paciente::withTrashed()->where('email', 'like', '%'.self::DOMINIO)->get();

        if ($pacientes->isEmpty()) {
            $this->info('No hay datos de prueba que borrar.');

            return self::SUCCESS;
        }

        DB::transaction(function () use ($pacientes) {
            Cita::withTrashed()->whereIn('paciente_id', $pacientes->pluck('id'))->forceDelete();
            $pacientes->each->forceDelete();
        });

        $this->info("Datos de prueba eliminados ({$pacientes->count()} pacientes y sus citas).");

        return self::SUCCESS;
    }
}
