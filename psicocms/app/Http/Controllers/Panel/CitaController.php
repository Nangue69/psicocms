<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\CambiarEstadoCitaRequest;
use App\Http\Requests\Panel\GuardarCitaRequest;
use App\Models\Cita;
use App\Models\Paciente;
use App\Services\CitaService;
use App\Services\DisponibilidadService;
use App\Support\Telefono;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class CitaController extends Controller
{
    private const POR_PAGINA = 15;

    public function __construct(
        private CitaService $citas,
        private DisponibilidadService $disponibilidad,
    ) {}

    public function index(Request $peticion): View
    {
        $filtros = $this->filtros($peticion);

        $consulta = Cita::query()->with('paciente');

        match ($filtros['cuando']) {
            'proximas' => $consulta->whereDate('fecha', '>=', today())->orderBy('fecha')->orderBy('hora_inicio'),
            'pasadas' => $consulta->whereDate('fecha', '<', today())->orderByDesc('fecha')->orderByDesc('hora_inicio'),
            default => $consulta->orderByDesc('fecha')->orderByDesc('hora_inicio'),
        };

        $consulta
            ->when($filtros['desde'], fn ($q, $desde) => $q->whereDate('fecha', '>=', $desde))
            ->when($filtros['hasta'], fn ($q, $hasta) => $q->whereDate('fecha', '<=', $hasta))
            ->when($filtros['modalidad'], fn ($q, $modalidad) => $q->where('modalidad', $modalidad))
            ->when($filtros['estado'], fn ($q, $estado) => $q->where('estado', $estado))
            ->when($filtros['q'], function ($q, $texto) {
                $digitos = Telefono::normalizar($texto);

                $q->whereHas('paciente', function ($p) use ($texto, $digitos) {
                    $p->where(function ($p) use ($texto, $digitos) {
                        $p->where('nombre', 'like', "%{$texto}%")
                            ->orWhere('apellidos', 'like', "%{$texto}%");

                        if (strlen($digitos) >= 3) {
                            $p->orWhere('telefono', 'like', "%{$digitos}%");
                        }
                    });
                });
            });

        return view('panel.citas.index', [
            'citas' => $consulta->paginate(self::POR_PAGINA)->withQueryString(),
            'filtros' => $filtros,
            'estadisticas' => [
                'hoy' => Cita::activas()->whereDate('fecha', today())->count(),
                'semana' => Cita::activas()->whereBetween('fecha', [today()->startOfWeek(), today()->endOfWeek()])->count(),
                'pendientes' => Cita::where('estado', 'pendiente')->whereDate('fecha', '>=', today())->count(),
            ],
        ]);
    }

    public function crear(Request $peticion): View
    {
        $cita = new Cita([
            'modalidad' => array_key_exists($peticion->query('modalidad'), Cita::MODALIDADES) ? $peticion->query('modalidad') : 'online',
            'fecha' => $this->fechaValida($peticion->query('fecha')) ?? today(),
            'hora_inicio' => preg_match('/^\d{2}:\d{2}$/', (string) $peticion->query('hora')) ? $peticion->query('hora') : null,
            'estado' => 'confirmada',
        ]);

        if (ctype_digit((string) $peticion->query('paciente'))) {
            $paciente = Paciente::find((int) $peticion->query('paciente'));
            if ($paciente) {
                $cita->setRelation('paciente', $paciente);
            }
        }

        return view('panel.citas.crear', $this->datosFormulario($cita));
    }

    public function guardar(GuardarCitaRequest $peticion): RedirectResponse
    {
        $datos = $peticion->validated();
        $cita = $this->citas->guardar($datos);

        return $this->volver($peticion, $cita, route('panel.citas.index'))
            ->with('exito', "Cita creada: {$cita->descripcion}.".$this->avisoTitular($datos, $cita));
    }

    public function ver(Cita $cita): View
    {
        return view('panel.citas.ver', ['cita' => $cita->load('paciente')]);
    }

    public function editar(Cita $cita): View
    {
        return view('panel.citas.editar', $this->datosFormulario($cita->load('paciente')));
    }

    public function actualizar(GuardarCitaRequest $peticion, Cita $cita): RedirectResponse
    {
        $datos = $peticion->validated();
        $cita = $this->citas->guardar($datos, $cita);

        return $this->volver($peticion, $cita, route('panel.citas.ver', $cita))
            ->with('exito', 'Cambios guardados.'.$this->avisoTitular($datos, $cita));
    }

    public function pacientePorTelefono(Request $peticion): JsonResponse
    {
        $telefono = Telefono::normalizar((string) $peticion->query('telefono'));

        $paciente = strlen($telefono) >= 9
            ? Paciente::withTrashed()->where('telefono', $telefono)->first(['id', 'nombre', 'apellidos', 'email', 'deleted_at'])
            : null;

        return response()->json($paciente ? [
            'existe' => true,
            'nombre' => $paciente->nombre,
            'apellidos' => $paciente->apellidos,
            'email' => $paciente->email,
            'nombre_completo' => $paciente->nombre_completo,
        ] : ['existe' => false]);
    }

    private function avisoTitular(array $datos, Cita $cita): string
    {
        $titular = $this->citas->titularDistinto($datos, $cita);

        return $titular
            ? " Ese teléfono ya era de {$titular}, así que la cita se ha añadido a su ficha (sin cambiarle el nombre)."
            : '';
    }

    public function cambiarEstado(CambiarEstadoCitaRequest $peticion, Cita $cita): JsonResponse|RedirectResponse
    {
        $cita->update(['estado' => $peticion->validated('estado')]);

        $mensaje = 'La cita de '.($cita->paciente?->nombre_completo ?? 'paciente').' ahora está «'
            .Cita::ESTADOS[$cita->estado]['texto'].'».';

        if ($peticion->expectsJson()) {
            return response()->json([
                'estado' => $cita->estado,
                'etiqueta' => Cita::ESTADOS[$cita->estado]['texto'],
                'mensaje' => $mensaje,
            ]);
        }

        return back()->with('exito', $mensaje);
    }

    public function eliminar(Request $peticion, Cita $cita): RedirectResponse
    {
        $descripcion = $cita->descripcion;
        $cita->delete();

        return $this->volver($peticion, $cita, route('panel.citas.index'))
            ->with('exito', "Cita eliminada ({$descripcion}).");
    }

    /**
     * Las acciones lanzadas desde el calendario (volver=calendario) regresan a el, en el dia de la cita.
     */
    private function volver(Request $peticion, Cita $cita, string $porDefecto): RedirectResponse
    {
        if ($peticion->input('volver') === 'calendario') {
            return redirect()->route('panel.citas.calendario', ['fecha' => $cita->fecha->toDateString()]);
        }

        return redirect($porDefecto);
    }

    private function datosFormulario(Cita $cita): array
    {
        return ['cita' => $cita] + $this->disponibilidad->datosFormularioCita();
    }

    private function filtros(Request $peticion): array
    {
        $cuando = $peticion->query('cuando', 'proximas');

        return [
            'cuando' => in_array($cuando, ['proximas', 'pasadas', 'todas'], true) ? $cuando : 'proximas',
            'desde' => $this->fechaValida($peticion->query('desde'))?->toDateString(),
            'hasta' => $this->fechaValida($peticion->query('hasta'))?->toDateString(),
            'modalidad' => array_key_exists($peticion->query('modalidad'), Cita::MODALIDADES) ? $peticion->query('modalidad') : null,
            'estado' => array_key_exists($peticion->query('estado'), Cita::ESTADOS) ? $peticion->query('estado') : null,
            'q' => mb_substr(trim((string) $peticion->query('q')), 0, 80) ?: null,
        ];
    }

    private function fechaValida(mixed $valor): ?Carbon
    {
        if (! is_string($valor) || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $valor)) {
            return null;
        }

        try {
            return Carbon::createFromFormat('Y-m-d', $valor)->startOfDay();
        } catch (\Throwable) {
            return null;
        }
    }
}
