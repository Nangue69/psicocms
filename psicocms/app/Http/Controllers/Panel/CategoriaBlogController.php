<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\EliminarCategoriaRequest;
use App\Http\Requests\Panel\GuardarCategoriaRequest;
use App\Http\Requests\Panel\OrdenarCategoriasRequest;
use App\Models\Articulo;
use App\Models\CategoriaBlog;
use App\Services\BlogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoriaBlogController extends Controller
{
    public function __construct(private BlogService $blog) {}

    public function index(Request $peticion): View
    {
        $categorias = CategoriaBlog::ordenadas()->withCount('articulos')->get();
        $editando = ctype_digit((string) $peticion->query('editar'))
            ? $categorias->firstWhere('id', (int) $peticion->query('editar'))
            : null;

        return view('panel.blog.categorias.index', [
            'categorias' => $categorias,
            'editando' => $editando,
            'sinCategoria' => Articulo::whereNull('categoria_id')->count(),
        ]);
    }

    public function guardar(GuardarCategoriaRequest $peticion): RedirectResponse
    {
        $categoria = $this->blog->guardarCategoria($peticion->validated());

        return redirect()
            ->route('panel.blog.categorias')
            ->with('exito', "Categoría «{$categoria->nombre}» creada.");
    }

    public function actualizar(GuardarCategoriaRequest $peticion, CategoriaBlog $categoria): RedirectResponse
    {
        $categoria = $this->blog->guardarCategoria($peticion->validated(), $categoria);

        return redirect()
            ->route('panel.blog.categorias')
            ->with('exito', "Categoría «{$categoria->nombre}» guardada.");
    }

    public function eliminar(EliminarCategoriaRequest $peticion, CategoriaBlog $categoria): RedirectResponse
    {
        $nombre = $categoria->nombre;
        $destinoId = $peticion->validated('mover_a');
        $movidos = $this->blog->eliminarCategoria($categoria, $destinoId ? (int) $destinoId : null);

        $detalle = '';
        if ($movidos) {
            $destino = $destinoId ? '«'.CategoriaBlog::find($destinoId)?->nombre.'»' : 'sin categoría';
            $detalle = $movidos === 1
                ? " Su artículo ha pasado a {$destino}."
                : " Sus {$movidos} artículos han pasado a {$destino}.";
        }

        return redirect()
            ->route('panel.blog.categorias')
            ->with('exito', "Categoría «{$nombre}» eliminada.{$detalle}");
    }

    public function ordenar(OrdenarCategoriasRequest $peticion): JsonResponse
    {
        $this->blog->ordenarCategorias($peticion->validated('orden'));

        return response()->json(['mensaje' => 'Orden de las categorías guardado.']);
    }
}
