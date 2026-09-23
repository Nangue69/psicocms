<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\GuardarArticuloRequest;
use App\Models\Articulo;
use App\Models\CategoriaBlog;
use App\Services\BlogService;
use App\Support\Slug;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\View\View;

class ArticuloController extends Controller
{
    private const POR_PAGINA = 10;

    private const ANCHO_RECOMENDADO = 1200;

    public function __construct(private BlogService $blog) {}

    public function index(Request $peticion): View
    {
        $filtros = [
            'q' => mb_substr(trim((string) $peticion->query('q')), 0, 80) ?: null,
            'categoria' => ctype_digit((string) $peticion->query('categoria')) ? (int) $peticion->query('categoria') : null,
            'estado' => array_key_exists((string) $peticion->query('estado'), Articulo::ESTADOS) ? $peticion->query('estado') : null,
        ];

        $articulos = Articulo::query()
            ->with('categoria')
            ->when($filtros['q'], fn ($q, $texto) => $q->where(fn ($q) => $q
                ->where('titulo', 'like', "%{$texto}%")
                ->orWhere('extracto', 'like', "%{$texto}%")))
            ->when($filtros['categoria'], fn ($q, $id) => $q->where('categoria_id', $id))
            ->when($filtros['estado'], fn ($q, $estado) => match ($estado) {
                'borrador' => $q->where('estado', 'borrador'),
                'programado' => $q->where('estado', 'publicado')->where('publicado_en', '>', now()),
                default => $q->where('estado', 'publicado')->where(fn ($q) => $q->whereNull('publicado_en')->orWhere('publicado_en', '<=', now())),
            })
            ->orderByRaw("estado = 'borrador' desc")
            ->orderByDesc('publicado_en')
            ->orderByDesc('updated_at')
            ->paginate(self::POR_PAGINA)
            ->withQueryString();

        return view('panel.blog.articulos.index', [
            'articulos' => $articulos,
            'filtros' => $filtros,
            'categorias' => CategoriaBlog::ordenadas()->pluck('nombre', 'id')->all(),
            'totales' => [
                'total' => Articulo::count(),
                'publicados' => Articulo::where('estado', 'publicado')->count(),
                'borradores' => Articulo::where('estado', 'borrador')->count(),
            ],
        ]);
    }

    public function crear(): View
    {
        return view('panel.blog.articulos.crear', $this->datosFormulario(new Articulo(['estado' => 'borrador'])));
    }

    public function guardar(GuardarArticuloRequest $peticion): RedirectResponse
    {
        $articulo = $this->blog->guardarArticulo($peticion->validated(), $peticion->file('imagen'));

        return redirect()
            ->route('panel.blog.articulos.editar', $articulo)
            ->with('exito', $this->mensajeGuardado($articulo, 'creado'))
            ->with('aviso', $this->avisoImagenPequena($peticion->file('imagen')));
    }

    public function editar(Articulo $articulo): View
    {
        return view('panel.blog.articulos.editar', $this->datosFormulario($articulo->load('categoria')));
    }

    public function actualizar(GuardarArticuloRequest $peticion, Articulo $articulo): RedirectResponse
    {
        $articulo = $this->blog->guardarArticulo($peticion->validated(), $peticion->file('imagen'), $articulo);

        return redirect()
            ->route('panel.blog.articulos.editar', $articulo)
            ->with('exito', $this->mensajeGuardado($articulo, 'guardado'))
            ->with('aviso', $this->avisoImagenPequena($peticion->file('imagen')));
    }

    public function eliminar(Articulo $articulo): RedirectResponse
    {
        $titulo = $articulo->titulo;
        $this->blog->eliminarArticulo($articulo);

        return redirect()
            ->route('panel.blog.articulos')
            ->with('exito', "Artículo «{$titulo}» eliminado.");
    }

    /**
     * Direccion (slug) que tendra el articulo, sin repetir ninguna existente.
     */
    public function slug(Request $peticion): JsonResponse
    {
        $texto = mb_substr((string) $peticion->query('texto'), 0, 200);
        $ignorar = ctype_digit((string) $peticion->query('ignorar')) ? (int) $peticion->query('ignorar') : null;

        return response()->json(['slug' => Slug::unico($texto, Articulo::class, $ignorar)]);
    }

    private function datosFormulario(Articulo $articulo): array
    {
        return [
            'articulo' => $articulo,
            'categorias' => CategoriaBlog::ordenadas()->pluck('nombre', 'id')->all(),
        ];
    }

    /**
     * La imagen se acepta aunque sea pequeña, pero se avisa de que puede verse borrosa.
     */
    private function avisoImagenPequena(?UploadedFile $imagen): ?string
    {
        if (! $imagen) {
            return null;
        }

        $medidas = @getimagesize($imagen->getRealPath());

        if (! $medidas || $medidas[0] >= self::ANCHO_RECOMENDADO) {
            return null;
        }

        return "La imagen se ha guardado, pero mide {$medidas[0]} px de ancho: en pantallas grandes puede verse borrosa. "
            .'Lo ideal son '.self::ANCHO_RECOMENDADO.' px o más.';
    }

    private function mensajeGuardado(Articulo $articulo, string $accion): string
    {
        return match ($articulo->estado_visible) {
            'publicado' => "Artículo {$accion} y publicado.",
            'programado' => "Artículo {$accion}. Se publicará el ".$articulo->publicado_en->translatedFormat('j \d\e F \a \l\a\s H:i').'.',
            default => "Artículo {$accion} como borrador. Aún no se ve en tu web.",
        };
    }
}
