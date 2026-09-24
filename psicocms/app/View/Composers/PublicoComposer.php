<?php

namespace App\View\Composers;

use App\Services\ContenidoWebService;
use App\Services\TemaService;
use App\Support\PaginasPublicas;
use Illuminate\View\View;

/**
 * Pone en todas las vistas de los temas lo que necesitan para pintarse: ajustes, contenido,
 * tema activo y navegacion. Lo que el controlador ya haya pasado manda (la vista previa de
 * temas pasa un tema distinto del activo a proposito).
 */
class PublicoComposer
{
    public function __construct(
        private ContenidoWebService $contenido,
        private TemaService $temas,
    ) {}

    public function compose(View $vista): void
    {
        $tema = $vista->getData()['tema'] ?? $this->temas->activo();
        $modo = $vista->getData()['modo'] ?? $this->temas->modoActivo();

        $datos = $this->contenido->todo() + [
            'tema' => $tema,
            'modo' => $modo,
            'temas' => $this->temas,
            'web' => $this->contenido,
            'datosTema' => $this->temas->datos($tema),
            'secciones' => $this->temas->secciones($tema),
            'navegacion' => $this->navegacion($modo),
            'esVistaPrevia' => false,
        ];

        $vista->with(array_merge($datos, $vista->getData()));
    }

    /**
     * El menu: en multipagina son las paginas activas; en landing, las secciones que se pintan.
     */
    private function navegacion(string $modo): array
    {
        $activa = fn (string $seccion) => $this->contenido->seccionActiva($seccion);

        if ($modo === 'multipagina') {
            return PaginasPublicas::menu($activa);
        }

        $enMenu = ['sobre-mi' => 'Sobre mí', 'servicios' => 'Servicios', 'especialidades' => 'Especialidades',
            'planes' => 'Precios', 'blog' => 'Blog', 'faq' => 'Preguntas', 'contacto' => 'Contacto'];

        return array_intersect_key($enMenu, array_flip($this->temas->secciones()));
    }
}
