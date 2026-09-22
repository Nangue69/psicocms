<?php

namespace App\Models;

use App\Support\Telefono;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Paciente extends Model
{
    use SoftDeletes;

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

    public function setTelefonoAttribute(?string $valor): void
    {
        $this->attributes['telefono'] = Telefono::normalizar($valor);
    }

    public function citas(): HasMany
    {
        return $this->hasMany(Cita::class);
    }

    public function sesiones(): HasMany
    {
        return $this->hasMany(SesionHistoria::class);
    }

    public function getNombreCompletoAttribute(): string
    {
        return trim($this->nombre.' '.$this->apellidos);
    }

    public function getInicialesAttribute(): string
    {
        $inicial = fn (?string $texto) => $texto ? mb_strtoupper(mb_substr(trim($texto), 0, 1)) : '';

        return $inicial($this->nombre).$inicial($this->apellidos);
    }
}
