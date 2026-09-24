<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Finder\Finder;

/**
 * Crea una copia en WebP de cada imagen de ejemplo, al lado de la original.
 * ImagenService sirve la WebP cuando existe y deja la original como respaldo.
 */
class OptimizarImagenes extends Command
{
    protected $signature = 'psicocms:optimizar-imagenes {--rehacer : Vuelve a generar las que ya existen}';

    protected $description = 'Genera la version WebP de las imagenes de ejemplo de public/img';

    public function handle(): int
    {
        $carpeta = public_path('img');

        if (! is_dir($carpeta)) {
            $this->error('No existe la carpeta public/img.');

            return self::FAILURE;
        }

        $hechas = 0;
        $ahorro = 0;

        foreach (Finder::create()->files()->in($carpeta)->name('/\.(jpe?g|png)$/i') as $archivo) {
            $destino = preg_replace('/\.[^.]+$/', '.webp', $archivo->getRealPath());

            if (is_file($destino) && ! $this->option('rehacer')) {
                continue;
            }

            $imagen = @imagecreatefromstring((string) file_get_contents($archivo->getRealPath()));

            if (! $imagen) {
                $this->warn("  No se ha podido leer {$archivo->getFilename()}");

                continue;
            }

            imagepalettetotruecolor($imagen);
            imagealphablending($imagen, false);
            imagesavealpha($imagen, true);
            imagewebp($imagen, $destino, 82);
            imagedestroy($imagen);

            // Con algunos PNG planos la WebP sale mas grande: en ese caso no compensa guardarla
            if (filesize($destino) >= $archivo->getSize()) {
                unlink($destino);
                $this->line(sprintf('  %-26s se queda como está (la WebP no la mejora)', $archivo->getFilename()));

                continue;
            }

            $hechas++;
            $ahorro += $archivo->getSize() - filesize($destino);

            $this->line(sprintf('  %-26s %6.1f KB → %6.1f KB',
                $archivo->getFilename(), $archivo->getSize() / 1024, filesize($destino) / 1024));
        }

        $this->info(sprintf('%d imágenes convertidas. %.0f KB menos por descargar.', $hechas, $ahorro / 1024));

        return self::SUCCESS;
    }
}
