<?php

namespace App\Services;

use App\Models\Articulo;
use App\Models\Especialidad;
use App\Models\Faq;
use App\Models\Plan;
use App\Models\Servicio;
use App\Support\SeccionesWeb;
use App\Support\Telefono;

/**
 * Todo lo que necesitan las plantillas publicas, en un solo sitio.
 * Lo usan la vista previa de temas (F12) y la web publica (F16).
 */
class ContenidoWebService
{
    public function __construct(private AjustesService $ajustes, private ImagenService $imagenes) {}

    public function todo(): array
    {
        $ajustes = $this->ajustes->todos();

        return [
            'ajustes' => $ajustes,
            'nombre' => $ajustes['psicologa_nombre_publico'] ?? ($ajustes['sitio_nombre'] ?? 'PsicoCMS'),
            'servicios' => Servicio::activos()->get(),
            'especialidades' => Especialidad::activas()->get(),
            'planes' => Plan::activos()->get()->groupBy('modalidad'),
            'faqs' => Faq::activas()->get(),
            'articulos' => Articulo::publicados()->with('categoria')->limit(3)->get(),
            'contacto' => $this->contacto(),
            'estadisticas' => $this->estadisticas(),
        ];
    }

    public function imagen(string $clave): ?string
    {
        return $this->imagenes->url($clave);
    }

    /**
     * Texto alternativo de la imagen: el que haya escrito la psicologa, o el que propone la plantilla.
     */
    public function alt(string $clave, string $porDefecto = ''): string
    {
        return $this->imagenes->alt($clave, $porDefecto);
    }

    /**
     * Interruptor de una parte de la web que no es una seccion de la pagina (redes, mapa...).
     */
    public function seccionActiva(string $seccion): bool
    {
        $clave = SeccionesWeb::clave($seccion);

        return $clave ? $this->ajustes->booleano($clave, true) : true;
    }

    /**
     * La accion principal de la web. Normalmente es reservar cita; si la psicologa ha apagado
     * las reservas, pasa a ser llamarla, escribirle por WhatsApp o mandarle un email.
     */
    public function accionPrincipal(string $modo, ?string $textoReserva = null): ?array
    {
        if ($this->seccionActiva('reservas')) {
            return [
                'url' => $this->enlace('reservas', $modo),
                'texto' => $textoReserva ?: 'Pide tu cita',
                'icono' => null,
                'externo' => false,
            ];
        }

        $contacto = $this->contacto();

        if ($contacto['telefono_enlace']) {
            return [
                'url' => $contacto['telefono_enlace'],
                'texto' => 'Llámame',
                'icono' => 'fa-solid fa-phone',
                'externo' => false,
            ];
        }

        if ($contacto['whatsapp_enlace']) {
            return [
                'url' => $contacto['whatsapp_enlace'],
                'texto' => 'Escríbeme por WhatsApp',
                'icono' => 'fa-brands fa-whatsapp',
                'externo' => true,
            ];
        }

        if ($contacto['email_enlace']) {
            return [
                'url' => $contacto['email_enlace'],
                'texto' => 'Escríbeme un email',
                'icono' => 'fa-regular fa-envelope',
                'externo' => false,
            ];
        }

        return null;
    }

    /**
     * Telefono, WhatsApp y email listos para pintar y para sus enlaces.
     */
    public function contacto(): array
    {
        $telefono = (string) $this->ajustes->obtener('telefono_citas');
        $whatsapp = (string) $this->ajustes->obtener('whatsapp');
        $email = (string) $this->ajustes->obtener('email_citas');
        $nombre = (string) $this->ajustes->obtener('psicologa_nombre_publico');

        return [
            'telefono' => $telefono ? Telefono::formatear($telefono) : null,
            'telefono_enlace' => $telefono ? 'tel:'.Telefono::paraEnlace($telefono) : null,
            'whatsapp_enlace' => $whatsapp
                ? 'https://wa.me/'.Telefono::paraWhatsapp($whatsapp).'?text='.rawurlencode("Hola {$nombre}, me gustaría pedir una cita.")
                : null,
            'email' => $email ?: null,
            'email_enlace' => $email ? 'mailto:'.$email : null,
            'direccion' => trim((string) $this->ajustes->obtener('direccion')),
            'ciudad' => trim((string) $this->ajustes->obtener('ciudad')),
            'codigo_postal' => trim((string) $this->ajustes->obtener('codigo_postal')),
            'mapa_url' => (string) $this->ajustes->obtener('mapa_url') ?: null,
            'horario' => (string) $this->ajustes->obtener('horario_atencion'),
        ];
    }

    /**
     * Cifras reales para la franja de estadisticas (nunca inventadas).
     */
    public function estadisticas(): array
    {
        return array_values(array_filter([
            ($anios = (int) $this->ajustes->obtener('anios_experiencia')) > 0
                ? ['valor' => $anios, 'sufijo' => '+', 'texto' => 'años de experiencia']
                : null,
            ($especialidades = Especialidad::activas()->count()) > 0
                ? ['valor' => $especialidades, 'sufijo' => '', 'texto' => 'especialidades']
                : null,
            ($articulos = Articulo::publicados()->count()) > 0
                ? ['valor' => $articulos, 'sufijo' => '', 'texto' => 'artículos publicados']
                : null,
        ]));
    }

    /**
     * Enlace de la seccion, segun el modo del tema (una sola pagina o varias).
     */
    public function enlace(string $seccion, string $modo): string
    {
        $rutas = [
            'inicio' => '/',
            'sobre-mi' => '/sobre-mi',
            'servicios' => '/servicios',
            'especialidades' => '/especialidades',
            'planes' => '/planes',
            'blog' => '/blog',
            'faq' => '/preguntas-frecuentes',
            'reservas' => '/pedir-cita',
            'contacto' => '/contacto',
        ];

        if ($modo === 'multipagina') {
            return url($rutas[$seccion] ?? '/');
        }

        return $seccion === 'inicio' ? '#inicio' : '#'.$seccion;
    }
}
