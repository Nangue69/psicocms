<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $table = 'faqs';

    protected $fillable = ['pregunta', 'respuesta', 'orden', 'activa'];

    protected function casts(): array
    {
        return ['activa' => 'boolean'];
    }

    public function scopeActivas(Builder $consulta): Builder
    {
        return $consulta->where('activa', true)->orderBy('orden');
    }
}
