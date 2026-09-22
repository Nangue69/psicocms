<?php

namespace App\Rules;

use App\Services\DisponibilidadService;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Carbon;

/**
 * Valida que una hora sea un hueco libre de la disponibilidad (sin solapes, sin vacaciones, dentro
 * del horario marcado). Reutilizable en el panel y en la reserva publica (F17).
 */
class HuecoDisponible implements ValidationRule
{
    public function __construct(
        private ?string $fecha,
        private ?string $modalidad,
        private ?int $citaExcluida = null,
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! $this->fecha || ! in_array($this->modalidad, array_keys(DisponibilidadService::MODALIDADES), true)) {
            return;
        }

        try {
            $fecha = Carbon::createFromFormat('Y-m-d', $this->fecha)->startOfDay();
        } catch (\Throwable) {
            return;
        }

        $motivo = app(DisponibilidadService::class)
            ->motivoNoDisponible($fecha, (string) $value, $this->modalidad, $this->citaExcluida);

        if ($motivo) {
            $fail($motivo);
        }
    }
}
