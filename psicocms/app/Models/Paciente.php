<?php

namespace App\Models;

use App\Models\Concerns\NormalizaTelefono;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Paciente extends Model
{
    use NormalizaTelefono, SoftDeletes;

    public const ESTADOS = [
        'activo' => ['texto' => 'Activo', 'badge' => 'exito', 'icono' => 'fa-solid fa-circle-check'],
        'pausado' => ['texto' => 'Pausado', 'badge' => 'aviso', 'icono' => 'fa-regular fa-circle-pause'],
        'alta' => ['texto' => 'De alta', 'badge' => 'lavanda', 'icono' => 'fa-solid fa-flag-checkered'],
    ];

    public const GENEROS = [
        'sin_especificar' => 'Prefiere no decirlo',
        'mujer' => 'Mujer',
        'hombre' => 'Hombre',
        'otro' => 'Otro',
    ];

    protected $table = 'pacientes';

    protected $fillable = [
        'telefono', 'nombre', 'apellidos', 'email', 'fecha_nacimiento', 'genero',
        'dni', 'direccion', 'ciudad', 'estado', 'motivo_principal', 'notas',
        'consentimiento_datos', 'fecha_consentimiento',
    ];

    protected function casts(): array
    {
        return [
            'fecha_nacimiento' => 'date',
            'fecha_consentimiento' => 'date',
            'consentimiento_datos' => 'boolean',
        ];
    }

    public function citas(): HasMany
    {
        return $this->hasMany(Cita::class);
    }

    /**
     * Ultima cita ya pasada (o completada) y proxima cita pendiente o confirmada.
     */
    public function ultimaCita(): HasOne
    {
        return $this->hasOne(Cita::class)->ofMany(
            ['fecha' => 'max', 'hora_inicio' => 'max'],
            fn (Builder $consulta) => $consulta->where('estado', '!=', 'cancelada')->whereDate('fecha', '<=', today())
        );
    }

    public function proximaCita(): HasOne
    {
        return $this->hasOne(Cita::class)->ofMany(
            ['fecha' => 'min', 'hora_inicio' => 'min'],
            fn (Builder $consulta) => $consulta->whereIn('estado', ['pendiente', 'confirmada'])->whereDate('fecha', '>=', today())
        );
    }

    public function ultimaSesion(): HasOne
    {
        return $this->hasOne(SesionHistoria::class)->ofMany('fecha', 'max');
    }

    public function scopeActivos(Builder $consulta): Builder
    {
        return $consulta->where('estado', 'activo');
    }

    public function sesiones(): HasMany
    {
        return $this->hasMany(SesionHistoria::class);
    }

    public function getNombreCompletoAttribute(): string
    {
        return trim($this->nombre.' '.$this->apellidos);
    }

    public function getEdadAttribute(): ?int
    {
        return $this->fecha_nacimiento?->age;
    }

    /**
     * Modalidad en la que se le atiende normalmente: la de su cita mas reciente.
     */
    public function getModalidadHabitualAttribute(): ?string
    {
        return $this->relationLoaded('ultimaCita') || $this->relationLoaded('proximaCita')
            ? ($this->ultimaCita?->modalidad ?? $this->proximaCita?->modalidad)
            : $this->citas()->orderByDesc('fecha')->orderByDesc('hora_inicio')->value('modalidad');
    }

    public function getInicialesAttribute(): string
    {
        $inicial = fn (?string $texto) => $texto ? mb_strtoupper(mb_substr(trim($texto), 0, 1)) : '';

        return $inicial($this->nombre).$inicial($this->apellidos);
    }
}
