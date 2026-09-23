<?php

namespace App\Services;

use App\Models\Paciente;
use App\Models\PlantillaDocumento;
use App\Models\Psicologa;
use App\Support\HtmlSeguro;
use App\Support\Telefono;
use Symfony\Component\HttpFoundation\Response;

/**
 * Plantillas de documentos legales y su relleno con los datos reales del paciente.
 */
class DocumentoService
{
    public const TIPOS = [
        'proteccion_datos' => [
            'titulo' => 'Consentimiento informado y protección de datos',
            'descripcion' => 'El documento que firma cada paciente antes de empezar la terapia.',
            'icono' => 'fa-solid fa-file-signature',
        ],
    ];

    /**
     * Huecos que se sustituyen al generar el PDF. El texto explica de dónde sale cada dato.
     */
    public const PLACEHOLDERS = [
        'Datos del paciente' => [
            'nombre' => 'Nombre',
            'apellidos' => 'Apellidos',
            'dni' => 'DNI o NIE',
            'telefono' => 'Teléfono',
            'email' => 'Email',
            'direccion' => 'Dirección',
            'fecha_nacimiento' => 'Fecha de nacimiento',
        ],
        'Tus datos' => [
            'psicologa_nombre' => 'Tu nombre',
            'psicologa_colegiado' => 'Tu número de colegiada',
            'consulta_direccion' => 'Dirección de la consulta',
        ],
        'Otros' => [
            'fecha_hoy' => 'Fecha de hoy',
        ],
    ];

    private const SIN_DATO = '__________________';

    public function __construct(
        private PdfService $pdf,
        private AjustesService $ajustes,
    ) {}

    /**
     * Texto del hueco tal y como se escribe en la plantilla. Se construye aqui porque en Blade
     * las llaves dobles dentro de llaves dobles no se pueden escribir tal cual.
     */
    public static function hueco(string $clave): string
    {
        return '{'.'{'.$clave.'}'.'}';
    }

    public function plantilla(string $tipo = 'proteccion_datos'): PlantillaDocumento
    {
        return PlantillaDocumento::firstOrCreate(
            ['tipo' => $tipo],
            ['titulo' => self::TIPOS[$tipo]['titulo'] ?? 'Documento', 'contenido' => '']
        );
    }

    public function guardar(string $tipo, array $datos): PlantillaDocumento
    {
        $plantilla = $this->plantilla($tipo);

        $plantilla->update([
            'titulo' => $datos['titulo'],
            'contenido' => HtmlSeguro::limpiar($datos['contenido'] ?? ''),
        ]);

        return $plantilla;
    }

    /**
     * PDF de la plantilla: con paciente, relleno; sin paciente, con líneas para rellenar a mano.
     */
    public function pdf(string $tipo, ?Paciente $paciente = null): Response
    {
        $plantilla = $this->plantilla($tipo);
        $nombre = $paciente
            ? $plantilla->titulo.' '.$paciente->nombre_completo
            : $plantilla->titulo;

        return $this->pdf->descargar('pdf.documento', [
            'titulo' => $plantilla->titulo,
            'contenido' => $this->rellenar($plantilla->contenido, $paciente),
            'psicologa' => $this->psicologa(),
            'colegiado' => (string) $this->ajustes->obtener('numero_colegiado'),
            'paciente' => $paciente,
        ], $nombre);
    }

    public function rellenar(?string $html, ?Paciente $paciente): string
    {
        $valores = $this->valores($paciente);
        $reemplazos = [];

        foreach ($valores as $clave => $valor) {
            $reemplazos[self::hueco($clave)] = $valor !== '' ? e($valor) : self::SIN_DATO;
        }

        return strtr((string) $html, $reemplazos);
    }

    /**
     * Campos del paciente que la plantilla usa y él todavía no tiene rellenos.
     *
     * @return string[]
     */
    public function datosQueFaltan(string $tipo, Paciente $paciente): array
    {
        $contenido = (string) $this->plantilla($tipo)->contenido;
        $valores = $this->valores($paciente);
        $faltan = [];

        foreach (self::PLACEHOLDERS['Datos del paciente'] as $clave => $etiqueta) {
            if (str_contains($contenido, self::hueco($clave)) && ($valores[$clave] ?? '') === '') {
                $faltan[] = $etiqueta;
            }
        }

        return $faltan;
    }

    private function valores(?Paciente $paciente): array
    {
        return [
            'nombre' => (string) $paciente?->nombre,
            'apellidos' => (string) $paciente?->apellidos,
            'dni' => (string) $paciente?->dni,
            'telefono' => $paciente ? Telefono::formatear($paciente->telefono) : '',
            'email' => (string) $paciente?->email,
            'direccion' => $paciente ? trim($paciente->direccion.' '.$paciente->ciudad) : '',
            'fecha_nacimiento' => $paciente?->fecha_nacimiento?->translatedFormat('j \d\e F \d\e Y') ?? '',
            'psicologa_nombre' => $this->psicologa(),
            'psicologa_colegiado' => (string) $this->ajustes->obtener('numero_colegiado'),
            'consulta_direccion' => trim(
                (string) $this->ajustes->obtener('direccion').' '.(string) $this->ajustes->obtener('ciudad')
            ),
            'fecha_hoy' => today()->translatedFormat('j \d\e F \d\e Y'),
        ];
    }

    private function psicologa(): string
    {
        $psicologa = Psicologa::first();

        return $psicologa ? trim($psicologa->nombre.' '.$psicologa->apellidos) : '';
    }
}
