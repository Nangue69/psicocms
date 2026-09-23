<?php

namespace App\Support;

use App\Models\Psicologa;

/**
 * Las dos preferencias de aspecto del panel: modo claro u oscuro y color principal.
 * Los colores aqui listados tienen su paleta en public/css/panel/variables.css.
 */
class AparienciaPanel
{
    public const TEMA_POR_DEFECTO = 'claro';

    public const COLOR_POR_DEFECTO = 'azul';

    public const TEMAS = [
        'claro' => ['nombre' => 'Claro', 'descripcion' => 'Fondo luminoso, como hasta ahora.'],
        'oscuro' => ['nombre' => 'Oscuro', 'descripcion' => 'Descansa la vista si trabajas de noche.'],
    ];

    /** La muestra es el color que se ve en el tema claro; en oscuro se aclara solo. */
    public const COLORES = [
        'azul' => ['nombre' => 'Azul sereno', 'muestra' => '#3a5a80'],
        'salvia' => ['nombre' => 'Verde salvia', 'muestra' => '#4f7a68'],
        'lavanda' => ['nombre' => 'Lavanda', 'muestra' => '#6b58a8'],
        'terracota' => ['nombre' => 'Terracota', 'muestra' => '#9a6448'],
        'turquesa' => ['nombre' => 'Turquesa', 'muestra' => '#2f7684'],
        'ciruela' => ['nombre' => 'Ciruela', 'muestra' => '#7a4c6a'],
        'ocre' => ['nombre' => 'Ocre suave', 'muestra' => '#8d6f35'],
        'grafito' => ['nombre' => 'Grafito', 'muestra' => '#414b5c'],
    ];

    public static function tema(?Psicologa $psicologa): string
    {
        return isset(self::TEMAS[$psicologa?->tema_panel]) ? $psicologa->tema_panel : self::TEMA_POR_DEFECTO;
    }

    public static function color(?Psicologa $psicologa): string
    {
        return isset(self::COLORES[$psicologa?->color_panel]) ? $psicologa->color_panel : self::COLOR_POR_DEFECTO;
    }
}
