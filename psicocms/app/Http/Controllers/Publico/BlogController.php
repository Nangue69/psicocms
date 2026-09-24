<?php

namespace App\Http\Controllers\Publico;

use App\Http\Controllers\Controller;
use App\Models\Articulo;
use App\Models\CategoriaBlog;
use App\Support\PaginasPublicas;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Blog publico: listado paginado, filtro por categoria y pagina de cada articulo.
 * La seccion entera depende del interruptor «Blog» (middleware seccion:blog en las rutas).
 */
class BlogController extends Controller
{
    private const POR_PAGINA = 9;

    /** Palabras por minuto para estimar cuanto se tarda en leer un articulo. */
    private const VELOCIDAD_LECTURA = 200;

    public function index(Request $peticion): View
    {
        return $this->listado($peticion, null);
    }

    public function categoria(Request $peticion, CategoriaBlog $categoria): View
    {
        return $this->listado($peticion, $categoria);
    }

    public function articulo(Articulo $articulo): View
    {
        abort_unless($articulo->estado_visible === 'publicado', 404);

        $articulo->load('categoria');
        $this->contarVisita($articulo);

        return view('themes._compartido.paginas.blog-articulo', [
            'articulo' => $articulo,
            'minutos' => $this->minutosDeLectura($articulo),
            'relacionados' => $this->relacionados($articulo),
            'compartir' => $this->enlacesParaCompartir($articulo),
            'pagina' => 'blog',
            'datosPagina' => PaginasPublicas::datos('blog'),
            'seo' => [
                'titulo' => $articulo->meta_titulo ?: $articulo->titulo,
                'descripcion' => $articulo->meta_descripcion ?: $articulo->extracto,
                'tipo' => 'article',
            ],
            'jsonLdExtra' => [$this->datosDelArticulo($articulo)],
        ]);
    }

    private function listado(Request $peticion, ?CategoriaBlog $categoria): View
    {
        $articulos = Articulo::publicados()
            ->with('categoria')
            ->when($categoria, fn ($consulta) => $consulta->where('categoria_id', $categoria->id))
            ->paginate(self::POR_PAGINA)
            ->withQueryString();

        return view('themes._compartido.paginas.blog', [
            'articulos' => $articulos,
            'categorias' => $this->categoriasConArticulos(),
            'categoriaActiva' => $categoria,
            'pagina' => 'blog',
            'datosPagina' => PaginasPublicas::datos('blog'),
            'seo' => [
                'titulo' => $categoria ? $categoria->nombre : 'Blog',
                'descripcion' => $categoria
                    ? ($categoria->descripcion ?: 'Artículos sobre '.mb_strtolower($categoria->nombre).'.')
                    : PaginasPublicas::PAGINAS['blog']['descripcion'],
                'h1' => $categoria ? $categoria->nombre : 'Blog',
            ],
        ]);
    }

    /** Solo se ofrecen las categorias que tienen algo publicado: un filtro vacio no sirve de nada. */
    private function categoriasConArticulos(): \Illuminate\Support\Collection
    {
        return CategoriaBlog::query()
            ->withCount(['articulos' => fn ($consulta) => $consulta->publicados()])
            ->orderBy('orden')
            ->get()
            ->filter(fn (CategoriaBlog $categoria) => $categoria->articulos_count > 0)
            ->values();
    }

    private function relacionados(Articulo $articulo): \Illuminate\Support\Collection
    {
        $mismaCategoria = Articulo::publicados()
            ->with('categoria')
            ->where('id', '!=', $articulo->id)
            ->when($articulo->categoria_id, fn ($consulta) => $consulta->where('categoria_id', $articulo->categoria_id))
            ->limit(3)
            ->get();

        if ($mismaCategoria->count() === 3 || ! $articulo->categoria_id) {
            return $mismaCategoria;
        }

        // Se completan con los mas recientes de cualquier categoria
        return $mismaCategoria->concat(
            Articulo::publicados()
                ->with('categoria')
                ->whereNotIn('id', $mismaCategoria->pluck('id')->push($articulo->id))
                ->limit(3 - $mismaCategoria->count())
                ->get()
        );
    }

    /**
     * Una visita por persona y articulo mientras dure su sesion: recargar no infla la cuenta.
     */
    private function contarVisita(Articulo $articulo): void
    {
        $vistos = session()->get('articulos_vistos', []);

        if (in_array($articulo->id, $vistos, true)) {
            return;
        }

        $articulo->incrementQuietly('visitas');
        session()->put('articulos_vistos', [...$vistos, $articulo->id]);
    }

    private function minutosDeLectura(Articulo $articulo): int
    {
        $palabras = str_word_count(strip_tags((string) $articulo->contenido));

        return max(1, (int) ceil($palabras / self::VELOCIDAD_LECTURA));
    }

    private function enlacesParaCompartir(Articulo $articulo): array
    {
        $url = route('publico.articulo', $articulo->slug);
        $texto = $articulo->titulo;

        return [
            'url' => $url,
            'whatsapp' => 'https://wa.me/?text='.rawurlencode($texto.' '.$url),
            'twitter' => 'https://twitter.com/intent/tweet?'.http_build_query(['text' => $texto, 'url' => $url]),
            'linkedin' => 'https://www.linkedin.com/sharing/share-offsite/?'.http_build_query(['url' => $url]),
        ];
    }

    private function datosDelArticulo(Articulo $articulo): array
    {
        return array_filter([
            '@type' => 'BlogPosting',
            'headline' => $articulo->titulo,
            'description' => $articulo->meta_descripcion ?: $articulo->extracto,
            'image' => $articulo->imagen_url ? url($articulo->imagen_url) : null,
            'datePublished' => $articulo->publicado_en?->toAtomString(),
            'dateModified' => $articulo->updated_at?->toAtomString(),
            'author' => ['@id' => url('/').'#psicologa'],
            'publisher' => ['@id' => url('/').'#psicologa'],
            'mainEntityOfPage' => route('publico.articulo', $articulo->slug),
            'articleSection' => $articulo->categoria?->nombre,
            'wordCount' => str_word_count(strip_tags((string) $articulo->contenido)) ?: null,
            'inLanguage' => 'es-ES',
            'text' => Str::limit(trim(strip_tags((string) $articulo->contenido)), 300) ?: null,
        ]);
    }
}
