<?php

namespace App\Support;

/**
 * Los textos fijos que los temas escriben por su cuenta (titulos de seccion, botones...).
 * Aqui esta el original de cada uno, que es a la vez el valor por defecto del seeder
 * y el texto al que vuelve el boton «Restaurar original» del panel.
 */
class FrasesPublicas
{
    public const FRASES = [
        'frase_hero_badge' => [
            'grupo' => 'Portada',
            'etiqueta' => 'Sello sobre tu foto',
            'original' => '100% resultados positivos',
        ],
        'frase_hero_boton' => [
            'grupo' => 'Portada',
            'etiqueta' => 'Botón principal',
            'original' => 'Pide tu cita',
        ],
        'frase_sobre_mi_subtitulo' => [
            'grupo' => 'Sobre mí',
            'etiqueta' => 'Antetítulo',
            'original' => 'Bienvenido a la consulta',
        ],
        'frase_sobre_mi_titulo' => [
            'grupo' => 'Sobre mí',
            'etiqueta' => 'Título',
            'original' => 'Brindando terapias psicológicas de la mejor calidad',
        ],
        'frase_servicios_subtitulo' => [
            'grupo' => 'Servicios',
            'etiqueta' => 'Antetítulo',
            'original' => 'Servicios que ofrezco',
        ],
        'frase_servicios_titulo' => [
            'grupo' => 'Servicios',
            'etiqueta' => 'Título',
            'original' => 'Acompañamiento para las personas que necesitan ayuda',
        ],
        'frase_especialidades_subtitulo' => [
            'grupo' => 'Especialidades',
            'etiqueta' => 'Antetítulo',
            'original' => 'En qué puedo ayudarte',
        ],
        'frase_especialidades_titulo' => [
            'grupo' => 'Especialidades',
            'etiqueta' => 'Título',
            'original' => 'Mis especialidades',
        ],
        'frase_pasos_titulo' => [
            'grupo' => 'Cómo empezar',
            'etiqueta' => 'Título',
            'original' => 'Así vamos a comenzar',
        ],
        'frase_planes_subtitulo' => [
            'grupo' => 'Planes y precios',
            'etiqueta' => 'Antetítulo',
            'original' => 'Planes y precios',
        ],
        'frase_planes_titulo' => [
            'grupo' => 'Planes y precios',
            'etiqueta' => 'Título',
            'original' => 'Elige la modalidad que mejor se adapte a ti',
        ],
        'frase_blog_subtitulo' => [
            'grupo' => 'Blog',
            'etiqueta' => 'Antetítulo',
            'original' => 'Desde el blog',
        ],
        'frase_blog_titulo' => [
            'grupo' => 'Blog',
            'etiqueta' => 'Título',
            'original' => 'Últimas publicaciones y artículos',
        ],
        'frase_faq_subtitulo' => [
            'grupo' => 'Preguntas frecuentes',
            'etiqueta' => 'Antetítulo',
            'original' => 'Resolvemos tus dudas',
        ],
        'frase_faq_titulo' => [
            'grupo' => 'Preguntas frecuentes',
            'etiqueta' => 'Título',
            'original' => 'Preguntas frecuentes',
        ],
        'frase_cta_titulo' => [
            'grupo' => 'Llamada final',
            'etiqueta' => 'Título',
            'original' => 'Abramos juntas la historia de tu corazón, te escucharé',
        ],
        'frase_cta_boton' => [
            'grupo' => 'Llamada final',
            'etiqueta' => 'Botón',
            'original' => 'Pedir una cita',
        ],
        'frase_footer_descripcion' => [
            'grupo' => 'Pie de página',
            'etiqueta' => 'Descripción bajo tu nombre',
            'original' => 'Psicología y asesoramiento para ayudarte a comprender lo que te pasa.',
        ],
        'frase_footer_horario' => [
            'grupo' => 'Pie de página',
            'etiqueta' => 'Encabezado del horario',
            'original' => 'Horario de consulta:',
        ],
        'frase_footer_redes' => [
            'grupo' => 'Pie de página',
            'etiqueta' => 'Encabezado de las redes',
            'original' => 'Sígueme en:',
        ],
        'frase_boton_ver_mas' => [
            'grupo' => 'Botones sueltos',
            'etiqueta' => 'Ver más (servicios y artículos)',
            'original' => 'Ver más',
        ],
        'frase_boton_pedir_cita' => [
            'grupo' => 'Botones sueltos',
            'etiqueta' => 'Pedir cita (barra del móvil)',
            'original' => 'Pedir cita',
        ],
    ];

    public static function claves(): array
    {
        return array_keys(self::FRASES);
    }

    /** clave => texto original. Es lo que siembra el seeder. */
    public static function originales(): array
    {
        return array_map(fn (array $frase) => $frase['original'], self::FRASES);
    }

    public static function porGrupos(): array
    {
        $grupos = [];

        foreach (self::FRASES as $clave => $frase) {
            $grupos[$frase['grupo']][$clave] = $frase;
        }

        return $grupos;
    }
}
