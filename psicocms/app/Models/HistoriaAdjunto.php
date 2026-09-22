<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistoriaAdjunto extends Model
{
    protected $table = 'historia_adjuntos';

    protected $fillable = ['sesion_id', 'nombre_original', 'ruta', 'mime', 'tamanio'];

    public function sesion(): BelongsTo
    {
        return $this->belongsTo(SesionHistoria::class, 'sesion_id');
    }

    public function getEsImagenAttribute(): bool
    {
        return str_starts_with($this->mime, 'image/');
    }
}
