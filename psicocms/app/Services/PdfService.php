<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/**
 * Generacion de PDF del panel. DejaVu Sans es la fuente por defecto de DomPDF y trae tildes y ñ.
 */
class PdfService
{
    public function descargar(string $vista, array $datos, string $nombre): Response
    {
        return $this->documento($vista, $datos)->download($this->nombreArchivo($nombre));
    }

    public function enNavegador(string $vista, array $datos, string $nombre): Response
    {
        return $this->documento($vista, $datos)->stream($this->nombreArchivo($nombre));
    }

    private function documento(string $vista, array $datos)
    {
        return Pdf::loadView($vista, $datos)
            ->setPaper('a4')
            ->setOptions([
                'defaultFont' => 'DejaVu Sans',
                'isRemoteEnabled' => false,
                'isHtml5ParserEnabled' => true,
                'chroot' => public_path(),
            ]);
    }

    private function nombreArchivo(string $nombre): string
    {
        return Str::slug(Str::limit($nombre, 80, ''), '-', 'es').'.pdf';
    }
}
