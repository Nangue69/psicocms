<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\GuardarSesionRequest;
use App\Models\HistoriaAdjunto;
use App\Models\Paciente;
use App\Models\SesionHistoria;
use App\Services\HistoriaService;
use App\Support\Telefono;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class HistoriaController extends Controller
{
    private const POR_PAGINA = 10;

    public function __construct(private HistoriaService $historias) {}

    /**
     * Listado general: pacientes con anotaciones, la fecha de la ultima y acceso directo a su historia.
     */
    public function index(Request $peticion): View
    {
        $texto = mb_substr(trim((string) $peticion->query('q')), 0, 80) ?: null;

        $pacientes = Paciente::query()
            ->withCount('sesiones')
            ->with('ultimaSesion')
            ->when($texto, function ($q, $texto) {
                $digitos = Telefono::normalizar($texto);

                $q->where(function ($q) use ($texto, $digitos) {
                    $q->where('nombre', 'like', "%{$texto}%")->orWhere('apellidos', 'like', "%{$texto}%");

                    if (strlen($digitos) >= 3) {
                        $q->orWhere('telefono', 'like', "%{$digitos}%");
                    }
                });
            })
            ->has('sesiones')
            ->orderBy('nombre')
            ->paginate(self::POR_PAGINA)
            ->withQueryString();

        return view('panel.historias.index', [
            'pacientes' => $pacientes,
            'q' => $texto,
            'totales' => [
                'pacientes' => Paciente::has('sesiones')->count(),
                'sesiones' => SesionHistoria::count(),
                'mes' => SesionHistoria::whereBetween('fecha', [today()->startOfMonth(), today()->endOfMonth()])->count(),
            ],
        ]);
    }

    /**
     * Historia de un paciente: es la pestana «Historia clinica» de su ficha.
     */
    public function porPaciente(Paciente $paciente): View
    {
        return view('panel.pacientes.ver', [
            'paciente' => $paciente->loadCount('citas'),
            'pestana' => 'historia',
            'citas' => null,
            'proxima' => $paciente->proximaCita,
            'ultima' => $paciente->ultimaCita,
            'sesiones' => $paciente->sesiones()
                ->with(['adjuntos', 'cita'])
                ->orderByDesc('fecha')
                ->orderByDesc('id')
                ->paginate(self::POR_PAGINA),
        ]);
    }

    public function crear(Request $peticion, Paciente $paciente): View
    {
        $sesion = new SesionHistoria([
            'fecha' => today()->toDateString(),
            'cita_id' => ctype_digit((string) $peticion->query('cita')) ? (int) $peticion->query('cita') : null,
        ]);

        return view('panel.historias.crear', $this->datosFormulario($paciente, $sesion));
    }

    public function guardar(GuardarSesionRequest $peticion, Paciente $paciente): RedirectResponse
    {
        $sesion = $this->historias->guardarSesion(
            $paciente,
            $peticion->validated(),
            $peticion->file('adjuntos') ?? []
        );

        return redirect()
            ->route('panel.pacientes.historia', $paciente)
            ->with('exito', 'Sesión del '.$sesion->fecha->translatedFormat('j \d\e F').' guardada en la historia de '.$paciente->nombre.'.');
    }

    public function editar(SesionHistoria $sesion): View
    {
        return view('panel.historias.editar', $this->datosFormulario($sesion->paciente, $sesion->load('adjuntos')));
    }

    public function actualizar(GuardarSesionRequest $peticion, SesionHistoria $sesion): RedirectResponse
    {
        $this->historias->guardarSesion(
            $sesion->paciente,
            $peticion->validated(),
            $peticion->file('adjuntos') ?? [],
            $sesion
        );

        return redirect()
            ->route('panel.pacientes.historia', $sesion->paciente)
            ->with('exito', 'Anotación guardada.');
    }

    public function eliminar(SesionHistoria $sesion): RedirectResponse
    {
        $paciente = $sesion->paciente;
        $fecha = $sesion->fecha->translatedFormat('j \d\e F \d\e Y');
        $this->historias->eliminarSesion($sesion->load('adjuntos'));

        return redirect()
            ->route('panel.pacientes.historia', $paciente)
            ->with('exito', "Anotación del {$fecha} eliminada, con sus archivos.");
    }

    /**
     * Unica via de acceso a un adjunto clinico: siempre autenticada y nunca desde public/.
     */
    public function adjunto(Request $peticion, HistoriaAdjunto $adjunto): BinaryFileResponse
    {
        abort_unless(Storage::disk(HistoriaService::DISCO)->exists($adjunto->ruta), 404);

        $ruta = Storage::disk(HistoriaService::DISCO)->path($adjunto->ruta);

        return $peticion->boolean('descargar')
            ? response()->download($ruta, $adjunto->nombre_original)
            : response()->file($ruta, [
                'Content-Type' => $adjunto->mime,
                'X-Content-Type-Options' => 'nosniff',
                'Content-Security-Policy' => "default-src 'none'; img-src 'self'; object-src 'self'",
            ]);
    }

    public function eliminarAdjunto(HistoriaAdjunto $adjunto): RedirectResponse
    {
        $sesion = $adjunto->sesion;
        $nombre = $adjunto->nombre_original;
        $this->historias->eliminarAdjunto($adjunto);

        return redirect()
            ->route('panel.historias.editar', $sesion)
            ->with('exito', "Archivo «{$nombre}» eliminado.");
    }

    private function datosFormulario(Paciente $paciente, SesionHistoria $sesion): array
    {
        return [
            'paciente' => $paciente,
            'sesion' => $sesion,
            'citas' => $paciente->citas()
                ->orderByDesc('fecha')
                ->limit(50)
                ->get()
                ->mapWithKeys(fn ($cita) => [
                    $cita->id => ucfirst($cita->fecha->translatedFormat('D j M Y')).' · '.$cita->inicio.' · '.($cita->modalidad === 'online' ? 'Online' : 'Presencial'),
                ])
                ->all(),
        ];
    }
}
