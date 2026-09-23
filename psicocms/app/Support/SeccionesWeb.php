<?php

namespace App\Support;

/**
 * Las partes de la web publica que se pueden encender y apagar desde el panel.
 * La clave es la de `ajustes`; el middleware SeccionActiva y TemaService leen de aqui.
 */
class SeccionesWeb
{
    public const SECCIONES = [
        'seccion_reservas' => [
            'nombre' => 'Reservas online',
            'icono' => 'fa-regular fa-calendar-check',
            'descripcion' => 'El formulario para que tus pacientes pidan cita ellos mismos.',
            'consecuencia' => 'Si lo apagas, el botón «Pedir cita» pasa a llamarte por teléfono o WhatsApp.',
            'grupo' => 'Lo principal',
        ],
        'seccion_servicios' => [
            'nombre' => 'Servicios',
            'icono' => 'fa-solid fa-hand-holding-heart',
            'descripcion' => 'El apartado donde cuentas en qué consiste tu terapia.',
            'consecuencia' => null,
            'grupo' => 'Lo principal',
        ],
        'seccion_especialidades' => [
            'nombre' => 'Especialidades',
            'icono' => 'fa-solid fa-brain',
            'descripcion' => 'Los temas que tratas: ansiedad, pareja, autoestima…',
            'consecuencia' => null,
            'grupo' => 'Lo principal',
        ],
        'seccion_planes' => [
            'nombre' => 'Planes y precios',
            'icono' => 'fa-solid fa-tags',
            'descripcion' => 'Tus tarifas de sesión online y presencial.',
            'consecuencia' => 'Hay quien prefiere no publicar precios y hablarlos en la primera llamada.',
            'grupo' => 'Lo principal',
        ],
        'seccion_blog' => [
            'nombre' => 'Blog',
            'icono' => 'fa-regular fa-newspaper',
            'descripcion' => 'Tus artículos publicados.',
            'consecuencia' => 'Apagarlo no borra nada: tus artículos siguen guardados en el panel.',
            'grupo' => 'Contenido',
        ],
        'seccion_faq' => [
            'nombre' => 'Preguntas frecuentes',
            'icono' => 'fa-regular fa-circle-question',
            'descripcion' => 'Las dudas habituales, respondidas antes de que te escriban.',
            'consecuencia' => null,
            'grupo' => 'Contenido',
        ],
        'seccion_testimonios' => [
            'nombre' => 'Testimonios',
            'icono' => 'fa-regular fa-comments',
            'descripcion' => 'Opiniones de pacientes.',
            'consecuencia' => 'Ojo con el secreto profesional: publica solo lo que te hayan autorizado por escrito.',
            'grupo' => 'Contenido',
        ],
        'seccion_newsletter' => [
            'nombre' => 'Boletín por email',
            'icono' => 'fa-regular fa-envelope-open',
            'descripcion' => 'Un formulario para que te dejen su correo.',
            'consecuencia' => null,
            'grupo' => 'Contenido',
        ],
        'seccion_redes' => [
            'nombre' => 'Redes sociales',
            'icono' => 'fa-solid fa-share-nodes',
            'descripcion' => 'Los iconos de tus redes en el pie de la web.',
            'consecuencia' => null,
            'grupo' => 'Contacto',
        ],
        'seccion_mapa' => [
            'nombre' => 'Mapa de la consulta',
            'icono' => 'fa-solid fa-location-dot',
            'descripcion' => 'El mapa con la dirección donde atiendes.',
            'consecuencia' => 'Si solo atiendes online, puedes apagarlo.',
            'grupo' => 'Contacto',
        ],
    ];

    /** Equivalencia entre el nombre corto que usan las plantillas y su clave de ajustes. */
    public const POR_PLANTILLA = [
        'reservas' => 'seccion_reservas',
        'servicios' => 'seccion_servicios',
        'especialidades' => 'seccion_especialidades',
        'planes' => 'seccion_planes',
        'blog' => 'seccion_blog',
        'faq' => 'seccion_faq',
        'testimonios' => 'seccion_testimonios',
        'newsletter' => 'seccion_newsletter',
        'redes' => 'seccion_redes',
        'mapa' => 'seccion_mapa',
    ];

    public static function clave(string $seccion): ?string
    {
        return self::POR_PLANTILLA[$seccion] ?? (isset(self::SECCIONES[$seccion]) ? $seccion : null);
    }

    public static function porGrupos(): array
    {
        $grupos = [];

        foreach (self::SECCIONES as $clave => $seccion) {
            $grupos[$seccion['grupo']][$clave] = $seccion;
        }

        return $grupos;
    }
}
