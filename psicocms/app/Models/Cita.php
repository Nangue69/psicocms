<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cita extends Model
{
    use SoftDeletes;

    public const ESTADOS = [
        'pendiente' => ['texto' => 'Pendiente', 'badge' => 'aviso', 'icono' => 'fa-regular fa-hourglass-half'],
        'confirmada' => ['texto' => 'Confirmada', 'badge' => 'exito', 'icono' => 'fa-solid fa-check'],
        'completada' => ['texto' => 'Completada', 'badge' => 'primario', 'icono' => 'fa-solid fa-flag-checkered'],
        'cancelada' => ['texto' => 'Cancelada', 'badge' => 'peligro', 'icono' => 'fa-solid fa-ban'],
        'no_asistio' => ['texto' => 'No asistió', 'badge' => 'neutro', 'icono' => 'fa-solid fa-user-slash'],
    ];

    public const MODALIDADES = [
        'online' => ['texto' => 'Online', 'badge' => 'primario', 'icono' => 'fa-solid fa-video'],
        'presencial' => ['texto' => 'Presencial', 'badge' => 'salvia', 'icono' => 'fa-solid fa-couch'],
    ];

    protected $table = 'citas';

    protected $fillable = [
        'paciente_id', 'fecha', 'hora_inicio', 'hora_fin',
        'modalidad', 'estado', 'motivo', 'notas_internas', 'origen',
    ];

    protected function casts(): array
    {
        return ['fecha' => 'date'];
    }

    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class)->withTrashed();
    }

    public function sesiones(): HasMany
    {
        return $this->hasMany(SesionHistoria::class);
    }

    public function scopeActivas(Builder $consulta): Builder
    {
        return $consulta->where('estado', '!=', 'cancelada');
    }

    public function getInicioAttribute(): string
    {
        return substr((string) $this->hora_inicio, 0, 5);
    }

    public function getFinAttribute(): string
    {
        return substr((string) $this->hora_fin, 0, 5);
    }

    public function getFechaLargaAttribute(): string
    {
        return ucfirst($this->fecha->translatedFormat('l j \d\e F \d\e Y'));
    }

    public function getDescripcionAttribute(): string
    {
        $nombre = $this->paciente?->nombre_completo ?? 'paciente';

        return "{$nombre}, ".$this->fecha->translatedFormat('l j \d\e F')." a las {$this->inicio}";
    }
}
