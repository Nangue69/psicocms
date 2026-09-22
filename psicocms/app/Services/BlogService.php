<?php

namespace App\Services;

use App\Models\Articulo;
use App\Models\CategoriaBlog;
use App\Support\HtmlSeguro;
use App\Support\Imagenes;
use App\Support\Slug;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BlogService
{
    public function guardarArticulo(array $datos, ?UploadedFile $imagen, ?Articulo $articulo = null): Articulo
    {
        $articulo ??= new Articulo(['visitas' => 0]);
        $contenido = HtmlSeguro::limpiar($datos['contenido'] ?? '');

        $publicadoEn = ! empty($datos['publicado_en'])
            ? Carbon::createFromFormat('Y-m-d\TH:i', $datos['publicado_en'])
            : null;

        if ($datos['estado'] === 'publicado' && ! $publicadoEn) {
            $publicadoEn = $articulo->publicado_en ?? now();
        }

        $articulo->fill([
            'titulo' => $datos['titulo'],
            'slug' => Slug::unico($datos['slug'] ?: $datos['titulo'], Articulo::class, $articulo->id),
            'extracto' => $datos['extracto'] ?: (Str::limit(HtmlSeguro::texto($contenido), 200) ?: null),
            'contenido' => $contenido ?: null,
            'categoria_id' => $datos['categoria_id'] ?? null,
            'estado' => $datos['estado'],
            'publicado_en' => $publicadoEn,
            'meta_titulo' => $datos['meta_titulo'] ?? null,
            'meta_descripcion' => $datos['meta_descripcion'] ?? null,
        ]);

        $imagenAnterior = $articulo->imagen;

        if ($imagen) {
            $articulo->imagen = Imagenes::guardarRecortada($imagen, 'blog');
        } elseif (! empty($datos['quitar_imagen'])) {
            $articulo->imagen = null;
        }

        $articulo->save();

        if ($imagenAnterior && $imagenAnterior !== $articulo->imagen) {
            Imagenes::borrar($imagenAnterior);
        }

        return $articulo;
    }

    public function eliminarArticulo(Articulo $articulo): void
    {
        $imagen = $articulo->imagen;
        $articulo->delete();
        Imagenes::borrar($imagen);
    }

    public function guardarCategoria(array $datos, ?CategoriaBlog $categoria = null): CategoriaBlog
    {
        $categoria ??= new CategoriaBlog(['orden' => (int) CategoriaBlog::max('orden') + 1]);

        $categoria->fill([
            'nombre' => $datos['nombre'],
            'slug' => Slug::unico($datos['slug'] ?: $datos['nombre'], CategoriaBlog::class, $categoria->id, 'categoria'),
            'descripcion' => $datos['descripcion'] ?? null,
        ])->save();

        return $categoria;
    }

    /**
     * Borra la categoria moviendo antes sus articulos a otra (o dejandolos sin categoria).
     *
     * @return int articulos movidos
     */
    public function eliminarCategoria(CategoriaBlog $categoria, ?int $destinoId): int
    {
        return DB::transaction(function () use ($categoria, $destinoId) {
            $movidos = $categoria->articulos()->update(['categoria_id' => $destinoId]);
            $categoria->delete();

            return $movidos;
        });
    }

    /**
     * @param  int[]  $ids  en el orden nuevo
     */
    public function ordenarCategorias(array $ids): void
    {
        DB::transaction(function () use ($ids) {
            foreach (array_values($ids) as $posicion => $id) {
                CategoriaBlog::whereKey($id)->update(['orden' => $posicion + 1]);
            }
        });
    }
}
