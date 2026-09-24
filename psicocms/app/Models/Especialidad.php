<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Especialidad extends Model
{
    protected $table = 'especialidades';

    protected $fillable = [
        'nombre', 'slug', 'icono', 'descripcion', 'contenido',
        'meta_titulo', 'meta_descripcion', 'orden', 'activa',
    ];

    protected function casts(): array
    {
        return ['activa' => 'boolean'];
    }

    public function scopeActivas(Builder $consulta): Builder
    {
        return $consulta->where('activa', true)->orderBy('orden');
    }

    /**
     * Solo tiene pagina propia cuando hay algo que contar: mientras no lo haya,
     * la tarjeta de la web no enlaza a ninguna parte.
     */
    public function getTienePaginaAttribute(): bool
    {
        return $this->activa && $this->slug && trim(strip_tags((string) $this->contenido)) !== '';
    }

    public function scopeConPagina(Builder $consulta): Builder
    {
        return $consulta->activas()->whereNotNull('slug')->whereNotNull('contenido');
    }
}
