<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\ConsentimientoRequest;
use App\Http\Requests\Panel\GuardarPlantillaRequest;
use App\Models\Paciente;
use App\Services\DocumentoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class DocumentoController extends Controller
{
    public function __construct(private DocumentoService $documentos) {}

    public function editar(): View
    {
        return view('panel.config.documentos', [
            'plantilla' => $this->documentos->plantilla('proteccion_datos'),
            'tipo' => DocumentoService::TIPOS['proteccion_datos'],
        ]);
    }

    public function guardar(GuardarPlantillaRequest $peticion): RedirectResponse
    {
        $this->documentos->guardar('proteccion_datos', $peticion->validated());

        return redirect()
            ->route('panel.config.documentos')
            ->with('exito', 'Plantilla guardada. Los próximos documentos se generarán con este texto.');
    }

    /**
     * Plantilla sin rellenar, con líneas para completar a mano.
     */
    public function vacia(): Response
    {
        return $this->documentos->pdf('proteccion_datos');
    }

    /**
     * Documento del paciente, con sus datos ya puestos.
     */
    public function dePaciente(Paciente $paciente, string $tipo): Response
    {
        abort_unless(array_key_exists($tipo, DocumentoService::TIPOS), 404);

        return $this->documentos->pdf($tipo, $paciente);
    }

    public function consentimiento(ConsentimientoRequest $peticion, Paciente $paciente): RedirectResponse
    {
        $firmado = $peticion->boolean('consentimiento_datos');

        $paciente->update([
            'consentimiento_datos' => $firmado,
            'fecha_consentimiento' => $firmado
                ? ($peticion->validated('fecha_consentimiento') ?: today()->toDateString())
                : null,
        ]);

        return redirect()
            ->route('panel.pacientes.ver', ['paciente' => $paciente, 'pestana' => 'documentos'])
            ->with('exito', $firmado
                ? 'Consentimiento marcado como firmado.'
                : 'Consentimiento marcado como pendiente de firma.');
    }
}
