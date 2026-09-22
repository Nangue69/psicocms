<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class SesionHistoria extends Model
{
    use SoftDeletes;

    protected $table = 'sesiones_historia';

    protected $fillable = ['paciente_id', 'cita_id', 'fecha', 'titulo', 'contenido'];

    protected function casts(): array
    {
        return ['fecha' => 'date'];
    }

    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class);
    }

    public function cita(): BelongsTo
    {
        return $this->belongsTo(Cita::class);
    }

    public function adjuntos(): HasMany
    {
        return $this->hasMany(HistoriaAdjunto::class, 'sesion_id');
    }
}
