<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Slug
{
    /**
     * Slug que no existe todavia en la tabla del modelo: «ansiedad», «ansiedad-2», «ansiedad-3»...
     *
     * @param  class-string<Model>  $modelo
     */
    public static function unico(string $texto, string $modelo, ?int $ignorarId = null, string $porDefecto = 'articulo'): string
    {
        $base = Str::limit(Str::slug($texto, '-', 'es'), 180, '') ?: $porDefecto;
        $base = rtrim($base, '-');
        $candidato = $base;
        $numero = 2;

        while ($modelo::query()
            ->where('slug', $candidato)
            ->when($ignorarId, fn ($consulta) => $consulta->whereKeyNot($ignorarId))
            ->exists()) {
            $candidato = "{$base}-{$numero}";
            $numero++;
        }

        return $candidato;
    }
}
