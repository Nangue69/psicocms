<?php

namespace App\Support;

use Illuminate\Support\Facades\Route;

/**
 * Unica definicion del menu lateral del panel y de las secciones que aun no estan construidas.
 * Cuando una fase construye una seccion, se borra de pendientes() y se crea su ruta real
 * con el MISMO nombre: el menu no hay que tocarlo.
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
    public static function pendientes(): array
    {
        return [
            'citas' => [
                'uri' => 'citas', 'ruta' => 'panel.citas.index',
                'titulo' => 'Citas', 'icono' => 'fa-regular fa-calendar-check',
                'descripcion' => 'Aquí verás todas tus citas en un listado con filtros, y podrás crear, cambiar o cancelar cualquiera de ellas.',
            ],
            'calendario' => [
                'uri' => 'citas/calendario', 'ruta' => 'panel.citas.calendario',
                'titulo' => 'Calendario', 'icono' => 'fa-regular fa-calendar-days',
                'descripcion' => 'Un calendario tipo agenda con tus citas por mes, semana o día, donde podrás crear y mover citas con un clic.',
            ],
            'pacientes' => [
                'uri' => 'pacientes', 'ruta' => 'panel.pacientes.index',
                'titulo' => 'Pacientes', 'icono' => 'fa-solid fa-user-group',
                'descripcion' => 'La ficha de cada paciente con sus datos, sus citas y sus documentos. Los pacientes que reserven desde tu web aparecerán aquí solos.',
            ],
            'historias' => [
                'uri' => 'historias', 'ruta' => 'panel.historias.index',
                'titulo' => 'Historias clínicas', 'icono' => 'fa-solid fa-notes-medical',
                'descripcion' => 'El seguimiento de cada paciente sesión a sesión, con tus notas y con fotos o PDF escaneados.',
            ],
            'articulos' => [
                'uri' => 'blog/articulos', 'ruta' => 'panel.blog.articulos',
                'titulo' => 'Artículos del blog', 'icono' => 'fa-regular fa-newspaper',
                'descripcion' => 'Escribe y publica artículos para tu web con un editor de texto sencillo, imágenes y categorías.',
            ],
            'categorias' => [
                'uri' => 'blog/categorias', 'ruta' => 'panel.blog.categorias',
                'titulo' => 'Categorías del blog', 'icono' => 'fa-solid fa-tags',
                'descripcion' => 'Organiza tus artículos por temas: ansiedad, pareja, autoestima…',
            ],
            'disponibilidad' => [
                'uri' => 'disponibilidad', 'ruta' => 'panel.disponibilidad',
                'titulo' => 'Disponibilidad', 'icono' => 'fa-regular fa-clock',
                'descripcion' => 'Marca los días y horas en los que atiendes, la duración de tus sesiones y tus vacaciones. Tu web solo ofrecerá esos huecos.',
            ],
            'faqs' => [
                'uri' => 'preguntas-frecuentes', 'ruta' => 'panel.faqs',
                'titulo' => 'Preguntas frecuentes', 'icono' => 'fa-regular fa-circle-question',
                'descripcion' => 'Las dudas habituales de tus pacientes, con sus respuestas, para mostrarlas en tu web.',
            ],
            'informacion' => [
                'uri' => 'web/informacion', 'ruta' => 'panel.web.informacion',
                'titulo' => 'Información pública', 'icono' => 'fa-regular fa-id-card',
                'descripcion' => 'Tus datos de contacto, tu presentación, tu dirección y todo lo que rellenaste en la instalación.',
            ],
            'servicios' => [
                'uri' => 'web/servicios', 'ruta' => 'panel.web.servicios',
                'titulo' => 'Servicios', 'icono' => 'fa-solid fa-hand-holding-heart',
                'descripcion' => 'Los tipos de terapia que ofreces, con su descripción e imagen.',
            ],
            'especialidades' => [
                'uri' => 'web/especialidades', 'ruta' => 'panel.web.especialidades',
                'titulo' => 'Especialidades', 'icono' => 'fa-solid fa-star',
                'descripcion' => 'Los temas en los que estás especializada.',
            ],
            'planes' => [
                'uri' => 'web/planes', 'ruta' => 'panel.web.planes',
                'titulo' => 'Planes y precios', 'icono' => 'fa-solid fa-euro-sign',
                'descripcion' => 'Tus tarifas para las sesiones online y presenciales.',
            ],
            'frases' => [
                'uri' => 'web/frases', 'ruta' => 'panel.web.frases',
                'titulo' => 'Frases públicas', 'icono' => 'fa-solid fa-quote-left',
                'descripcion' => 'Cambia cualquier texto que aparece por defecto en tu web para que suene como tú.',
            ],
            'imagenes' => [
                'uri' => 'web/imagenes', 'ruta' => 'panel.web.imagenes',
                'titulo' => 'Imágenes', 'icono' => 'fa-regular fa-images',
                'descripcion' => 'Sustituye las imágenes de ejemplo de tu web por las tuyas.',
            ],
            'temas' => [
                'uri' => 'web/temas', 'ruta' => 'panel.web.temas',
                'titulo' => 'Temas visuales', 'icono' => 'fa-solid fa-palette',
                'descripcion' => 'Elige entre 5 diseños para tu web y previsualízalos con tus datos antes de activarlos.',
            ],
            'redes' => [
                'uri' => 'web/redes', 'ruta' => 'panel.web.redes',
                'titulo' => 'Redes sociales', 'icono' => 'fa-solid fa-share-nodes',
                'descripcion' => 'Los enlaces a tus redes para que aparezcan en tu web.',
            ],
            'secciones' => [
                'uri' => 'config/secciones', 'ruta' => 'panel.config.secciones',
                'titulo' => 'Secciones activas', 'icono' => 'fa-solid fa-toggle-on',
                'descripcion' => 'Activa o desactiva partes de tu web, como el blog o las reservas online.',
            ],
            'email' => [
                'uri' => 'config/email', 'ruta' => 'panel.config.email',
                'titulo' => 'Email y notificaciones', 'icono' => 'fa-regular fa-envelope',
                'descripcion' => 'Recibe un email cada vez que alguien reserve una cita desde tu web.',
            ],
            'documentos' => [
                'uri' => 'config/documentos', 'ruta' => 'panel.config.documentos',
                'titulo' => 'Documentos legales', 'icono' => 'fa-solid fa-file-signature',
                'descripcion' => 'La plantilla del consentimiento de protección de datos, lista para descargar rellena con los datos de cada paciente.',
            ],
            'perfil' => [
                'uri' => 'perfil', 'ruta' => 'panel.perfil',
                'titulo' => 'Mi perfil', 'icono' => 'fa-regular fa-user',
                'descripcion' => 'Tus datos de acceso, tu contraseña y tu foto de perfil.',
            ],
            'buscar' => [
                'uri' => 'buscar', 'ruta' => 'panel.buscar',
                'titulo' => 'Buscador', 'icono' => 'fa-solid fa-magnifying-glass',
                'descripcion' => 'Encuentra de una vez pacientes, citas, notas de sesiones y artículos.',
            ],
            'ayuda' => [
                'uri' => 'ayuda', 'ruta' => 'panel.ayuda',
                'titulo' => 'Ayuda', 'icono' => 'fa-regular fa-life-ring',
                'descripcion' => 'Una guía sencilla, paso a paso, de todo lo que puedes hacer en tu panel.',
            ],
        ];
    }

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
