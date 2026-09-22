<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DisponibilidadConfig extends Model
{
    protected $table = 'disponibilidad_config';

    protected $fillable = [
        'modalidad', 'duracion_minutos', 'descanso_activo', 'descanso_minutos',
        'hora_inicio', 'hora_fin', 'requiere_reconfiguracion',
    ];

    protected function casts(): array
    {
        return [
            'descanso_activo' => 'boolean',
            'requiere_reconfiguracion' => 'boolean',
        ];
    }

    public function getPasoAttribute(): int
    {
        return $this->duracion_minutos + ($this->descanso_activo ? $this->descanso_minutos : 0);
    }
}
