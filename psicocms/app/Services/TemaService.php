<?php

namespace App\Services;

use Illuminate\Support\Facades\File;

class TemaService
{
    public const TEMA_POR_DEFECTO = 'serenidad';

    public const MODO_POR_DEFECTO = 'landing';

    private ?array $catalogo = null;

    public function __construct(private AjustesService $ajustes) {}

    /**
     * Descubre los temas leyendo resources/views/themes/<tema>/theme.json.
     * Anadir un tema es copiar una carpeta: no hay nada mas que registrar.
     */
    public function disponibles(): array
    {
        if ($this->catalogo !== null) {
            return $this->catalogo;
        }

        $catalogo = [];

        foreach (File::directories($this->rutaBase()) as $directorio) {
            $carpeta = basename($directorio);

            if (str_starts_with($carpeta, '_')) {
                continue;
            }

            $manifiesto = $directorio.DIRECTORY_SEPARATOR.'theme.json';

            if (! is_file($manifiesto)) {
                continue;
            }

            $datos = json_decode(file_get_contents($manifiesto), true);

            if (! is_array($datos)) {
                continue;
            }

            $catalogo[$carpeta] = $this->normalizar($carpeta, $datos);
        }

        uasort($catalogo, fn ($a, $b) => $a['orden'] <=> $b['orden']);

        return $this->catalogo = $catalogo;
    }

    public function existe(string $tema): bool
    {
        return array_key_exists($tema, $this->disponibles());
    }

    public function datos(string $tema): ?array
    {
        return $this->disponibles()[$tema] ?? null;
    }

    public function activo(): string
    {
        $tema = $this->ajustes->obtener('tema_activo', self::TEMA_POR_DEFECTO);

        return $this->existe($tema) ? $tema : self::TEMA_POR_DEFECTO;
    }

    public function modoActivo(): string
    {
        $modo = $this->ajustes->obtener('tema_modo', self::MODO_POR_DEFECTO);

        return in_array($modo, ['landing', 'multipagina'], true) ? $modo : self::MODO_POR_DEFECTO;
    }

    public function activar(string $tema, string $modo): void
    {
        if (! $this->existe($tema)) {
            return;
        }

        $this->ajustes->guardar('tema_activo', $tema, 'tema');
        $this->ajustes->guardar('tema_modo', $modo, 'tema');
    }

    /**
     * Secciones del tema, en su orden, quitando las que la psicologa tenga desactivadas.
     *
     * @return string[]
     */
    public function secciones(?string $tema = null): array
    {
        $datos = $this->datos($tema ?? $this->activo());
        $secciones = $datos['secciones'] ?: ['hero', 'sobre-mi', 'contacto'];

        $interruptores = [
            'servicios' => 'seccion_servicios',
            'especialidades' => 'seccion_especialidades',
            'planes' => 'seccion_planes',
            'blog' => 'seccion_blog',
            'faq' => 'seccion_faq',
            'reservas' => 'seccion_reservas',
        ];

        return array_values(array_filter(
            $secciones,
            fn ($seccion) => ! isset($interruptores[$seccion]) || $this->ajustes->booleano($interruptores[$seccion], true)
        ));
    }

    /**
     * Vista Blade de una seccion: la propia del tema si la sobrescribe, si no la compartida.
     */
    public function vista(string $seccion, ?string $tema = null): string
    {
        $tema ??= $this->activo();
        $datos = $this->datos($tema);

        if ($datos && in_array($seccion, $datos['vistas_propias'], true)
            && view()->exists("themes.{$tema}.secciones.{$seccion}")) {
            return "themes.{$tema}.secciones.{$seccion}";
        }

        return "themes._compartido.secciones.{$seccion}";
    }

    public function layout(?string $modo = null): string
    {
        $modo ??= $this->modoActivo();

        return $modo === 'multipagina'
            ? 'themes._compartido.layouts.multipagina'
            : 'themes._compartido.layouts.landing';
    }

    public function urlPrevisualizacion(string $tema): string
    {
        $relativa = "themes/{$tema}/preview.jpg";

        return is_file(public_path($relativa))
            ? asset_v($relativa)
            : asset_v('img/psicologa.jpg');
    }

    public function urlCss(string $tema): string
    {
        return asset_v("themes/{$tema}/css/theme.css");
    }

    private function rutaBase(): string
    {
        return resource_path('views/themes');
    }

    private function normalizar(string $carpeta, array $datos): array
    {
        return [
            'carpeta' => $carpeta,
            'nombre' => $datos['nombre'] ?? ucfirst($carpeta),
            'descripcion' => $datos['descripcion'] ?? '',
            'autor' => $datos['autor'] ?? '',
            'version' => $datos['version'] ?? '1.0.0',
            'orden' => $datos['orden'] ?? 99,
            'modos' => $datos['modos'] ?? ['landing', 'multipagina'],
            'paleta' => $datos['paleta'] ?? [],
            'secciones' => $datos['secciones'] ?? [],
            'vistas_propias' => $datos['vistas_propias'] ?? [],
        ];
    }
}
