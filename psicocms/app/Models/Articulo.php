<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Articulo extends Model
{
    protected $table = 'articulos';

    protected $fillable = [
        'categoria_id', 'titulo', 'slug', 'extracto', 'contenido', 'imagen',
        'estado', 'publicado_en', 'meta_titulo', 'meta_descripcion', 'visitas',
    ];

    protected function casts(): array
    {
        return ['publicado_en' => 'datetime'];
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(CategoriaBlog::class, 'categoria_id');
    }

    public function scopePublicados(Builder $consulta): Builder
    {
        return $consulta->where('estado', 'publicado')
            ->whereNotNull('publicado_en')
            ->where('publicado_en', '<=', now())
            ->orderByDesc('publicado_en');
    }
}
