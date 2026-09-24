<?php

namespace App\Http\Controllers\Publico;

use App\Http\Controllers\Controller;
use App\Models\Especialidad;
use App\Models\Servicio;
use App\Services\ContenidoWebService;
use App\Services\TemaService;
use App\Support\PaginasPublicas;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * La web publica. En modo landing todo vive en la portada y las URL de seccion
 * redirigen a su ancla; en multipagina cada pagina pinta las secciones que le tocan.
 */
class PublicoController extends Controller
{
    public function __construct(
        private TemaService $temas,
        private ContenidoWebService $contenido,
    ) {}

    public function inicio(): View
    {
        return $this->modo() === 'landing'
            ? $this->pintarLanding()
            : $this->pintarPagina('inicio');
    }

    public function pagina(string $pagina): View|RedirectResponse
    {
        abort_unless(PaginasPublicas::existe($pagina), 404);

        // En landing la pagina no existe como URL: se va a su ancla de la portada.
        // El destino tiene que ser absoluto, o el navegador volveria a esta misma direccion.
        if ($this->modo() === 'landing') {
            return redirect(url('/').$this->contenido->enlace($pagina, 'landing'), 301);
        }

        return $this->pintarPagina($pagina);
    }

    public function servicio(Servicio $servicio): View
    {
        abort_unless($servicio->activo, 404);

        // Las paginas de detalle existen tambien en modo «una sola pagina»: la portada sigue
        // siendo una sola pagina larga, pero cada servicio o especialidad merece su sitio propio.
        return view('themes._compartido.paginas.servicio', [
            'servicio' => $servicio,
            'otros' => Servicio::activos()->where('id', '!=', $servicio->id)->limit(3)->get(),
            'pagina' => 'servicios',
            'seo' => [
                'titulo' => $servicio->titulo,
                'descripcion' => $servicio->descripcion_corta,
                'h1' => $servicio->titulo,
            ],
        ]);
    }

    public function especialidad(Especialidad $especialidad): View
    {
        abort_unless($especialidad->tiene_pagina, 404);

        return view('themes._compartido.paginas.especialidad', [
            'especialidad' => $especialidad,
            'otras' => Especialidad::conPagina()->where('id', '!=', $especialidad->id)->limit(6)->get(),
            'pagina' => 'especialidades',
            'datosPagina' => PaginasPublicas::datos('especialidades'),
            'seo' => [
                'titulo' => $especialidad->meta_titulo ?: $especialidad->nombre,
                'descripcion' => $especialidad->meta_descripcion ?: $especialidad->descripcion,
            ],
        ]);
    }

    private function pintarLanding(): View
    {
        return view($this->temas->layout('landing'), [
            'modo' => 'landing',
            'pagina' => 'inicio',
            'secciones' => $this->temas->secciones(),
            'seo' => ['titulo' => null, 'descripcion' => null],
        ]);
    }

    private function pintarPagina(string $clave): View
    {
        $pagina = PaginasPublicas::datos($clave);
        $activas = $this->temas->secciones();

        return view($this->temas->layout('multipagina'), [
            'modo' => 'multipagina',
            'pagina' => $clave,
            'datosPagina' => $pagina,
            'secciones' => array_values(array_intersect($pagina['secciones'], $activas)),
            'seo' => [
                'titulo' => $clave === 'inicio' ? null : $pagina['titulo'],
                'descripcion' => $pagina['descripcion'],
                'h1' => $pagina['h1'],
            ],
        ]);
    }

    private function modo(): string
    {
        return $this->temas->modoActivo();
    }
}
