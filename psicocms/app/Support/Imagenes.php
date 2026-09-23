<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Guardado de imagenes subidas desde el panel (disco public, nombre generado, nunca el original).
 */
class Imagenes
{
    /**
     * Recorta la imagen al centro con la proporcion indicada, la reduce si es muy grande y la guarda en WebP.
     */
    public static function guardarRecortada(UploadedFile $archivo, string $carpeta, float $proporcion = 16 / 9, int $anchoMaximo = 1600): string
    {
        $origen = @imagecreatefromstring((string) file_get_contents($archivo->getRealPath()));

        if (! $origen) {
            return self::guardar($archivo, $carpeta);
        }

        $ancho = imagesx($origen);
        $alto = imagesy($origen);

        if ($ancho / $alto > $proporcion) {
            $recorteAlto = $alto;
            $recorteAncho = (int) round($alto * $proporcion);
        } else {
            $recorteAncho = $ancho;
            $recorteAlto = (int) round($ancho / $proporcion);
        }

        $x = (int) floor(($ancho - $recorteAncho) / 2);
        $y = (int) floor(($alto - $recorteAlto) / 2);
        $destinoAncho = min($anchoMaximo, $recorteAncho);
        $destinoAlto = (int) round($destinoAncho / $proporcion);

        $destino = imagecreatetruecolor($destinoAncho, $destinoAlto);
        imagealphablending($destino, false);
        imagesavealpha($destino, true);
        imagecopyresampled($destino, $origen, 0, 0, $x, $y, $destinoAncho, $destinoAlto, $recorteAncho, $recorteAlto);

        ob_start();
        imagewebp($destino, null, 82);
        $contenido = ob_get_clean();

        imagedestroy($origen);
        imagedestroy($destino);

        $ruta = trim($carpeta, '/').'/'.Str::uuid().'.webp';
        Storage::disk('public')->put($ruta, $contenido);

        return $ruta;
    }

    /**
     * Reduce la imagen si es mas ancha de lo necesario, respetando su forma. Para logotipos y
     * retratos recortados, donde un recorte a una proporcion fija estropearia la imagen.
     */
    public static function guardarAjustada(UploadedFile $archivo, string $carpeta, int $anchoMaximo = 1200): string
    {
        $origen = @imagecreatefromstring((string) file_get_contents($archivo->getRealPath()));

        if (! $origen) {
            return self::guardar($archivo, $carpeta);
        }

        $ancho = imagesx($origen);
        $alto = imagesy($origen);
        $destinoAncho = min($anchoMaximo, $ancho);
        $destinoAlto = (int) round($alto * ($destinoAncho / $ancho));

        $destino = imagecreatetruecolor($destinoAncho, $destinoAlto);
        imagealphablending($destino, false);
        imagesavealpha($destino, true);
        imagecopyresampled($destino, $origen, 0, 0, 0, 0, $destinoAncho, $destinoAlto, $ancho, $alto);

        ob_start();
        imagewebp($destino, null, 86);
        $contenido = ob_get_clean();

        imagedestroy($origen);
        imagedestroy($destino);

        $ruta = trim($carpeta, '/').'/'.Str::uuid().'.webp';
        Storage::disk('public')->put($ruta, $contenido);

        return $ruta;
    }

    public static function guardar(UploadedFile $archivo, string $carpeta): string
    {
        $extension = strtolower($archivo->guessExtension() ?: 'jpg');

        return $archivo->storeAs(trim($carpeta, '/'), Str::uuid().'.'.$extension, 'public');
    }

    public static function borrar(?string $ruta): void
    {
        if ($ruta && Storage::disk('public')->exists($ruta)) {
            Storage::disk('public')->delete($ruta);
        }
    }

    /**
     * URL relativa a la raiz (/storage/...): sigue funcionando si cambia el dominio de la web.
     */
    public static function url(?string $ruta): ?string
    {
        return $ruta ? '/storage/'.ltrim($ruta, '/') : null;
    }
}
