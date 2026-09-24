<?php

namespace App\Services;

use App\Models\ImagenWeb;
use App\Support\Imagenes;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

/**
 * Los huecos de imagen de la web publica: que imagen se ve en cada uno (la subida o la de ejemplo),
 * su texto alternativo y las subidas y restauraciones desde el panel.
 *
 * Las plantillas nunca escriben una ruta fija: piden la clave a este servicio.
 */
class ImagenService
{
    public const CARPETA = 'web';

    private const CLAVE_CACHE = 'psicocms.imagenes_web';

    /**
     * Un hueco por cada imagen que las plantillas pintan de verdad.
     *
     * proporcion: si la plantilla tiene un recuadro fijo, la imagen se recorta al centro con esa forma.
     *             null = se respeta la forma original (logotipos y retratos recortados).
     */
    private const CATALOGO = [
        'logo' => [
            'nombre' => 'Logotipo',
            'seccion' => 'Cabecera y pie',
            'ayuda' => 'Se ve arriba a la izquierda y en el pie de tu web. Mejor un PNG cuadrado y con el fondo transparente.',
            'medidas' => '200 × 200 px',
            'proporcion' => null,
            'ancho_maximo' => 400,
            'ancho_minimo' => 80,
            'ancho_recomendado' => 200,
            'alt' => false,
            'stock' => 'img/logo.png',
        ],
        'hero_retrato' => [
            'nombre' => 'Tu foto de portada',
            'seccion' => 'Portada',
            'ayuda' => 'La foto grande de la primera pantalla. Vertical y, a ser posible, con el fondo recortado (PNG).',
            'medidas' => '560 × 700 px',
            'proporcion' => null,
            'ancho_maximo' => 1000,
            'ancho_minimo' => 320,
            'ancho_recomendado' => 560,
            'alt' => true,
            'stock' => 'img/psicologa.png',
        ],
        'sobre_mi_foto' => [
            'nombre' => 'Foto de «Sobre mí»',
            'seccion' => 'Sobre mí',
            'ayuda' => 'Acompaña a tu presentación. Se recorta en vertical, así que céntrate en la imagen.',
            'medidas' => '520 × 600 px',
            'proporcion' => 520 / 600,
            'ancho_maximo' => 1040,
            'ancho_minimo' => 320,
            'ancho_recomendado' => 520,
            'alt' => true,
            'stock' => 'img/psicologia.jpg',
        ],
        'contacto_foto' => [
            'nombre' => 'Foto de la consulta',
            'seccion' => 'Contacto',
            'ayuda' => 'Una foto de tu consulta o de tu espacio de trabajo, junto a los datos de contacto.',
            'medidas' => '520 × 560 px',
            'proporcion' => 520 / 560,
            'ancho_maximo' => 1040,
            'ancho_minimo' => 320,
            'ancho_recomendado' => 520,
            'alt' => true,
            'stock' => 'img/terapia1.jpg',
        ],
        'reservas_foto' => [
            'nombre' => 'Foto junto al formulario de citas',
            'seccion' => 'Pedir cita',
            'ayuda' => 'Acompaña a los datos de contacto, al lado del formulario de reserva. Algo que transmita calma.',
            'medidas' => '560 × 420 px',
            'proporcion' => 4 / 3,
            'ancho_maximo' => 1120,
            'ancho_minimo' => 320,
            'ancho_recomendado' => 560,
            'alt' => true,
            'stock' => 'img/terapia2.jpg',
        ],
        'og_imagen' => [
            'nombre' => 'Imagen al compartir',
            'seccion' => 'Redes y buscadores',
            'ayuda' => 'La miniatura que se ve cuando alguien comparte tu web por WhatsApp o en redes sociales.',
            'medidas' => '1200 × 630 px',
            'proporcion' => 1200 / 630,
            'ancho_maximo' => 1200,
            'ancho_minimo' => 600,
            'ancho_recomendado' => 1200,
            'alt' => false,
            'stock' => 'img/psicologa.jpg',
        ],
    ];

    /** Imagenes de ejemplo de huecos que hoy ningun tema pinta; se mantienen por si una seccion futura las usa. */
    private const STOCK_EXTRA = [
        'servicio_fondo' => 'img/bg-services.png',
        'experiencia_foto' => 'img/exp1.jpg',
        'terapia_1' => 'img/terapia1.jpg',
        'terapia_3' => 'img/terapia3.jpg',
    ];

    private ?array $subidas = null;

    /**
     * URL de la imagen de ese hueco: la subida si existe y, si no, la de ejemplo.
     */
    public function url(string $clave): ?string
    {
        $ruta = $this->subidas()[$clave]['ruta'] ?? null;

        if ($ruta) {
            return Imagenes::url($ruta);
        }

        $stock = self::CATALOGO[$clave]['stock'] ?? self::STOCK_EXTRA[$clave] ?? null;

        return $stock ? asset_v(self::enWebp($stock)) : null;
    }

    /**
     * Si existe la version WebP de una imagen de ejemplo, se sirve esa: pesa bastante menos.
     * Si no, se queda la original (`php artisan psicocms:optimizar-imagenes` las genera).
     */
    private static function enWebp(string $ruta): string
    {
        $webp = preg_replace('/\.[^.]+$/', '.webp', $ruta);

        return is_file(public_path($webp)) ? $webp : $ruta;
    }

    /**
     * Texto alternativo: el que haya escrito la psicologa o el que propone la plantilla.
     */
    public function alt(string $clave, string $porDefecto = ''): string
    {
        return trim((string) ($this->subidas()[$clave]['alt'] ?? '')) ?: $porDefecto;
    }

    public function personalizada(string $clave): bool
    {
        return ! empty($this->subidas()[$clave]['ruta']);
    }

    public function existe(string $clave): bool
    {
        return isset(self::CATALOGO[$clave]);
    }

    public function datos(string $clave): array
    {
        return self::CATALOGO[$clave];
    }

    public function claves(): array
    {
        return array_keys(self::CATALOGO);
    }

    /**
     * El catalogo listo para pintar el panel, agrupado por la seccion de la web donde se ve cada imagen.
     */
    public function catalogo(): array
    {
        $grupos = [];

        foreach (self::CATALOGO as $clave => $hueco) {
            $grupos[$hueco['seccion']][] = $hueco + [
                'clave' => $clave,
                'url' => $this->url($clave),
                'personalizada' => $this->personalizada($clave),
                'alt_actual' => trim((string) ($this->subidas()[$clave]['alt'] ?? '')),
            ];
        }

        return $grupos;
    }

    public function guardar(string $clave, ?UploadedFile $archivo, ?string $alt): void
    {
        $hueco = self::CATALOGO[$clave];
        $registro = ImagenWeb::firstOrNew(['clave' => $clave]);
        $anterior = $registro->ruta;

        if ($archivo) {
            $registro->ruta = $hueco['proporcion']
                ? Imagenes::guardarRecortada($archivo, self::CARPETA, $hueco['proporcion'], $hueco['ancho_maximo'])
                : Imagenes::guardarAjustada($archivo, self::CARPETA, $hueco['ancho_maximo']);
        }

        $registro->alt = $hueco['alt'] ? (trim((string) $alt) ?: null) : null;
        $registro->save();

        $this->borrarSiNadieLaUsa($anterior, $registro->ruta);

        $this->olvidar();
    }

    /**
     * Vuelve a la imagen de ejemplo: borra el fichero subido y su registro.
     */
    public function restaurar(string $clave): void
    {
        $registro = ImagenWeb::where('clave', $clave)->first();

        if (! $registro) {
            return;
        }

        $ruta = $registro->ruta;
        $registro->delete();
        $this->borrarSiNadieLaUsa($ruta);

        $this->olvidar();
    }

    /**
     * Borra el fichero solo si ningun otro hueco lo esta usando: el asistente de instalacion
     * registra la misma foto en la portada y en «Sobre mi».
     */
    private function borrarSiNadieLaUsa(?string $ruta, ?string $nueva = null): void
    {
        if (! $ruta || $ruta === $nueva || ImagenWeb::where('ruta', $ruta)->exists()) {
            return;
        }

        Imagenes::borrar($ruta);
    }

    public function olvidar(): void
    {
        $this->subidas = null;
        Cache::forget(self::CLAVE_CACHE);
    }

    private function subidas(): array
    {
        if ($this->subidas !== null) {
            return $this->subidas;
        }

        if (! Schema::hasTable('imagenes_web')) {
            return $this->subidas = [];
        }

        return $this->subidas = Cache::rememberForever(
            self::CLAVE_CACHE,
            fn () => ImagenWeb::query()->get(['clave', 'ruta', 'alt'])
                ->mapWithKeys(fn (ImagenWeb $imagen) => [
                    $imagen->clave => ['ruta' => $imagen->ruta, 'alt' => $imagen->alt],
                ])->all()
        );
    }
}
