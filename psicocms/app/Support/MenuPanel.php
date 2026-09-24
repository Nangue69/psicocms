<?php

namespace App\Support;

use Illuminate\Support\Facades\Route;

/**
 * Unica definicion del menu lateral del panel: de aqui salen el menu y sus enlaces.
 */
class MenuPanel
{
    public static function elementos(): array
    {
        return [
            [
                'texto' => 'Inicio',
                'icono' => 'fa-solid fa-house',
                'ruta' => 'panel.inicio',
            ],
            [
                'clave' => 'citas',
                'texto' => 'Citas',
                'icono' => 'fa-regular fa-calendar-check',
                'hijos' => [
                    ['texto' => 'Listado de citas', 'ruta' => 'panel.citas.index', 'activo' => ['panel.citas.index', 'panel.citas.crear', 'panel.citas.editar', 'panel.citas.ver']],
                    ['texto' => 'Calendario', 'ruta' => 'panel.citas.calendario'],
                ],
            ],
            [
                'clave' => 'pacientes',
                'texto' => 'Pacientes',
                'icono' => 'fa-solid fa-user-group',
                'hijos' => [
                    ['texto' => 'Listado de pacientes', 'ruta' => 'panel.pacientes.index', 'activo' => ['panel.pacientes.*']],
                    ['texto' => 'Historias clínicas', 'ruta' => 'panel.historias.index', 'activo' => ['panel.historias.*']],
                ],
            ],
            [
                'clave' => 'blog',
                'texto' => 'Blog',
                'icono' => 'fa-regular fa-newspaper',
                'hijos' => [
                    ['texto' => 'Artículos', 'ruta' => 'panel.blog.articulos', 'activo' => ['panel.blog.articulos*']],
                    ['texto' => 'Categorías', 'ruta' => 'panel.blog.categorias', 'activo' => ['panel.blog.categorias*']],
                ],
            ],
            [
                'texto' => 'Disponibilidad',
                'icono' => 'fa-regular fa-clock',
                'ruta' => 'panel.disponibilidad',
                'activo' => ['panel.disponibilidad*'],
            ],
            [
                'texto' => 'Preguntas frecuentes',
                'icono' => 'fa-regular fa-circle-question',
                'ruta' => 'panel.faqs',
                'activo' => ['panel.faqs*'],
            ],
            [
                'separador' => 'Tu web',
            ],
            [
                'clave' => 'web',
                'texto' => 'Gestión web',
                'icono' => 'fa-solid fa-globe',
                'hijos' => [
                    ['texto' => 'Información pública', 'ruta' => 'panel.web.informacion'],
                    ['texto' => 'Servicios', 'ruta' => 'panel.web.servicios', 'activo' => ['panel.web.servicios*']],
                    ['texto' => 'Especialidades', 'ruta' => 'panel.web.especialidades', 'activo' => ['panel.web.especialidades*']],
                    ['texto' => 'Planes y precios', 'ruta' => 'panel.web.planes', 'activo' => ['panel.web.planes*']],
                    ['texto' => 'Frases públicas', 'ruta' => 'panel.web.frases'],
                    ['texto' => 'Imágenes', 'ruta' => 'panel.web.imagenes'],
                    ['texto' => 'Temas visuales', 'ruta' => 'panel.web.temas'],
                    ['texto' => 'Redes sociales', 'ruta' => 'panel.web.redes'],
                ],
            ],
            [
                'clave' => 'configuracion',
                'texto' => 'Configuración',
                'icono' => 'fa-solid fa-gear',
                'hijos' => [
                    ['texto' => 'Secciones activas', 'ruta' => 'panel.config.secciones'],
                    ['texto' => 'Email y notificaciones', 'ruta' => 'panel.config.email'],
                    ['texto' => 'Documentos legales', 'ruta' => 'panel.config.documentos'],
                ],
            ],
        ];
    }

    /**
     * Secciones con enlace en el panel que llegan en fases posteriores.
     */
    /**
     * Arbol del menu con los estados "activo" y "abierto" ya calculados para la peticion actual.
     */
    public static function arbol(): array
    {
        return array_map(function (array $elemento) {
            if (isset($elemento['separador'])) {
                return $elemento;
            }

            if (empty($elemento['hijos'])) {
                $elemento['activo'] = static::estaActivo($elemento);
                $elemento['url'] = static::url($elemento['ruta']);

                return $elemento;
            }

            $elemento['hijos'] = array_map(function (array $hijo) {
                $hijo['activo'] = static::estaActivo($hijo);
                $hijo['url'] = static::url($hijo['ruta']);

                return $hijo;
            }, $elemento['hijos']);

            $elemento['activo'] = collect($elemento['hijos'])->contains('activo', true);

            return $elemento;
        }, static::elementos());
    }

    private static function estaActivo(array $elemento): bool
    {
        return request()->routeIs(...($elemento['activo'] ?? [$elemento['ruta']]));
    }

    private static function url(string $ruta): string
    {
        return Route::has($ruta) ? route($ruta) : '#';
    }
}
