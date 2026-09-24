<?php

namespace App\Http\Controllers\Publico;

use App\Http\Controllers\Controller;
use App\Models\Articulo;
use App\Models\Especialidad;
use App\Models\Servicio;
use App\Services\AjustesService;
use App\Services\ContenidoWebService;
use App\Services\TemaService;
use App\Support\PaginasPublicas;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;

/**
 * sitemap.xml y robots.txt. Solo listan lo que de verdad existe: las secciones apagadas
 * en el panel no aparecen, y si la web esta marcada como «no salir en buscadores» tampoco.
 */
class SitemapController extends Controller
{
    public function __construct(
        private AjustesService $ajustes,
        private ContenidoWebService $contenido,
        private TemaService $temas,
    ) {}

    public function sitemap(): Response
    {
        return response()
            ->view('publico.sitemap', ['urls' => $this->urls()])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $indexar = $this->indexable();

        $lineas = [
            'User-agent: *',
            $indexar ? 'Disallow: /panel-psicologa' : 'Disallow: /',
        ];

        if ($indexar) {
            $lineas[] = 'Disallow: /acceso-psicologa';
            $lineas[] = 'Disallow: /instalacion';
            $lineas[] = '';
            $lineas[] = 'Sitemap: '.url('sitemap.xml');
        }

        return response(implode(PHP_EOL, $lineas).PHP_EOL)
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    private function indexable(): bool
    {
        return $this->ajustes->obtener('seo_robots', 'indexar') === 'indexar';
    }

    private function urls(): array
    {
        if (! $this->indexable()) {
            return [];
        }

        $urls = [['url' => url('/'), 'fecha' => null, 'prioridad' => '1.0']];

        $activa = fn (string $seccion) => $this->contenido->seccionActiva($seccion);

        // En «una sola pagina» las secciones no tienen URL propia (redirigen a su ancla),
        // pero las paginas de detalle si existen y deben salir en el sitemap igualmente.
        if ($this->temas->modoActivo() !== 'landing') {
            foreach (PaginasPublicas::visibles($activa) as $clave => $pagina) {
                if ($clave === 'inicio') {
                    continue;
                }

                $urls[] = ['url' => url($pagina['uri']), 'fecha' => null, 'prioridad' => '0.8'];
            }
        }

        if ($activa('servicios')) {
            foreach (Servicio::activos()->get(['slug', 'updated_at']) as $servicio) {
                $urls[] = [
                    'url' => url('servicios/'.$servicio->slug),
                    'fecha' => $servicio->updated_at?->toAtomString(),
                    'prioridad' => '0.6',
                ];
            }
        }

        if ($activa('especialidades')) {
            foreach (Especialidad::conPagina()->get(['slug', 'updated_at']) as $especialidad) {
                $urls[] = [
                    'url' => url('especialidades/'.$especialidad->slug),
                    'fecha' => $especialidad->updated_at?->toAtomString(),
                    'prioridad' => '0.6',
                ];
            }
        }

        // Los articulos entran en cuanto exista su ruta (FASE 18): asi el sitemap nunca lista un 404
        if ($activa('blog') && Route::has('publico.articulo')) {
            foreach (Articulo::publicados()->get(['slug', 'updated_at']) as $articulo) {
                $urls[] = [
                    'url' => url('blog/'.$articulo->slug),
                    'fecha' => $articulo->updated_at?->toAtomString(),
                    'prioridad' => '0.6',
                ];
            }
        }

        return $urls;
    }
}
