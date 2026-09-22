<?php

namespace App\Models;

use App\Support\Imagenes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Articulo extends Model
{
    public const ESTADOS = [
        'borrador' => ['texto' => 'Borrador', 'badge' => 'salvia', 'icono' => 'fa-solid fa-pen-ruler'],
        'publicado' => ['texto' => 'Publicado', 'badge' => 'primario', 'icono' => 'fa-solid fa-circle-check'],
        'programado' => ['texto' => 'Programado', 'badge' => 'lavanda', 'icono' => 'fa-regular fa-clock'],
    ];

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

    /**
     * Estado que ve la psicologa: un articulo publicado con fecha futura sale como «programado».
     */
    public function getEstadoVisibleAttribute(): string
    {
        if ($this->estado === 'publicado' && $this->publicado_en && $this->publicado_en->isFuture()) {
            return 'programado';
        }

        return $this->estado;
    }

    public function getImagenUrlAttribute(): ?string
    {
        return Imagenes::url($this->imagen);
    }

    public function scopePublicados(Builder $consulta): Builder
    {
        return $consulta->where('estado', 'publicado')
            ->whereNotNull('publicado_en')
            ->where('publicado_en', '<=', now())
            ->orderByDesc('publicado_en');
    }
}
