<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $table = 'planes';

    protected $fillable = [
        'nombre', 'modalidad', 'precio', 'periodo',
        'caracteristicas', 'icono', 'destacado', 'orden', 'activo',
    ];

    protected function casts(): array
    {
        return [
            'caracteristicas' => 'array',
            'precio' => 'decimal:2',
            'destacado' => 'boolean',
            'activo' => 'boolean',
        ];
    }

    public function scopeActivos(Builder $consulta): Builder
    {
        return $consulta->where('activo', true)->orderBy('orden');
    }
}
