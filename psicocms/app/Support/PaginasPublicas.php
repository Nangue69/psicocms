<?php

namespace App\Support;

/**
 * Las paginas de la web publica en modo multipagina: que URL tiene cada una, que secciones
 * del tema pinta y con que titulo sale en Google.
 *
 * En modo landing todas estas secciones van seguidas en la portada y estas URL redirigen a su ancla.
 */
class PaginasPublicas
{
    /**
     * seccion: la del interruptor de SeccionesWeb que hace falta para que la pagina exista (null = siempre).
     * secciones: las del tema que se pintan, en orden.
     */
    public const PAGINAS = [
        'inicio' => [
            'uri' => '/',
            'titulo' => 'Inicio',
            'menu' => null,
            'h1' => null,
            'seccion' => null,
            'secciones' => ['hero', 'servicios', 'pasos', 'estadisticas', 'cta'],
            'descripcion' => null,
        ],
        'sobre-mi' => [
            'uri' => 'sobre-mi',
            'titulo' => 'Sobre mí',
            'menu' => 'Sobre mí',
            'h1' => 'Sobre mí',
            'seccion' => null,
            'secciones' => ['sobre-mi', 'estadisticas', 'especialidades', 'cta'],
            'descripcion' => 'Quién soy, cómo trabajo y en qué puedo acompañarte.',
        ],
        'servicios' => [
            'uri' => 'servicios',
            'titulo' => 'Servicios',
            'menu' => 'Servicios',
            'h1' => 'Servicios',
            'seccion' => 'servicios',
            'secciones' => ['servicios', 'pasos', 'planes', 'cta'],
            'descripcion' => 'Las formas en las que puedo acompañarte, online y en consulta.',
        ],
        'especialidades' => [
            'uri' => 'especialidades',
            'titulo' => 'Especialidades',
            'menu' => 'Especialidades',
            'h1' => 'Especialidades',
            'seccion' => 'especialidades',
            'secciones' => ['especialidades', 'cta'],
            'descripcion' => 'Los temas que trabajo en consulta.',
        ],
        'planes' => [
            'uri' => 'planes',
            'titulo' => 'Planes y precios',
            'menu' => 'Precios',
            'h1' => 'Planes y precios',
            'seccion' => 'planes',
            'secciones' => ['planes', 'faq', 'cta'],
            'descripcion' => 'Tarifas de las sesiones online y presenciales.',
        ],
        'blog' => [
            'uri' => 'blog',
            'titulo' => 'Blog',
            'menu' => 'Blog',
            'h1' => 'Blog',
            'seccion' => 'blog',
            'secciones' => ['blog', 'cta'],
            'descripcion' => 'Artículos sobre psicología, bienestar y salud mental.',
        ],
        'faq' => [
            'uri' => 'preguntas-frecuentes',
            'titulo' => 'Preguntas frecuentes',
            'menu' => 'Preguntas',
            'h1' => 'Preguntas frecuentes',
            'seccion' => 'faq',
            'secciones' => ['faq', 'cta'],
            'descripcion' => 'Las dudas más habituales antes de empezar terapia.',
        ],
        'reservas' => [
            'uri' => 'pedir-cita',
            'titulo' => 'Pedir cita',
            'menu' => null,
            'h1' => 'Pide tu cita',
            'seccion' => 'reservas',
            'secciones' => ['reservas'],
            'descripcion' => 'Reserva tu sesión online o presencial en el horario que mejor te venga.',
        ],
        'contacto' => [
            'uri' => 'contacto',
            'titulo' => 'Contacto',
            'menu' => 'Contacto',
            'h1' => 'Contacto',
            'seccion' => null,
            'secciones' => ['contacto'],
            'descripcion' => 'Teléfono, WhatsApp, email y dirección de la consulta.',
        ],
    ];

    public static function existe(string $pagina): bool
    {
        return isset(self::PAGINAS[$pagina]);
    }

    public static function datos(string $pagina): array
    {
        return self::PAGINAS[$pagina] + ['clave' => $pagina];
    }

    /** Las paginas con URL propia (todas menos la portada). */
    public static function conUri(): array
    {
        return array_filter(self::PAGINAS, fn (array $pagina) => $pagina['uri'] !== '/');
    }

    /** Las paginas que existen ahora mismo, segun los interruptores del panel. */
    public static function visibles(callable $seccionActiva): array
    {
        return array_filter(
            self::PAGINAS,
            fn (array $pagina) => ! $pagina['seccion'] || $seccionActiva($pagina['seccion'])
        );
    }

    /** Solo las que llevan nombre de menu, en orden. */
    public static function menu(callable $seccionActiva): array
    {
        return array_map(
            fn (array $pagina) => $pagina['menu'],
            array_filter(self::visibles($seccionActiva), fn (array $pagina) => $pagina['menu'] !== null)
        );
    }
}
