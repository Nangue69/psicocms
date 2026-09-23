<?php

namespace App\Services;

use App\Models\Articulo;
use App\Models\Especialidad;
use App\Models\Faq;
use App\Models\ImagenWeb;
use App\Models\Plan;
use App\Models\Servicio;
use App\Support\Imagenes;
use App\Support\Telefono;

/**
 * Todo lo que necesitan las plantillas publicas, en un solo sitio.
 * Lo usan la vista previa de temas (F12) y la web publica (F16).
 */
class ContenidoWebService
{
    /** Imagen de stock que se usa cuando la psicologa no ha subido la suya. */
    private const IMAGENES_POR_DEFECTO = [
        'logo' => 'img/logo.png',
        'hero_retrato' => 'img/psicologa.png',
        'sobre_mi_foto' => 'img/psicologia.jpg',
        'servicio_fondo' => 'img/bg-services.png',
        'experiencia_foto' => 'img/exp1.jpg',
        'contacto_foto' => 'img/terapia1.jpg',
        'terapia_1' => 'img/terapia1.jpg',
        'terapia_2' => 'img/terapia2.jpg',
        'terapia_3' => 'img/terapia3.jpg',
        'og_imagen' => 'img/psicologa.jpg',
    ];

    private ?array $imagenes = null;

    public function __construct(private AjustesService $ajustes) {}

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
        $this->imagenes ??= ImagenWeb::pluck('ruta', 'clave')->all();

        if (! empty($this->imagenes[$clave])) {
            return Imagenes::url($this->imagenes[$clave]);
        }

        return isset(self::IMAGENES_POR_DEFECTO[$clave]) ? asset_v(self::IMAGENES_POR_DEFECTO[$clave]) : null;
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
