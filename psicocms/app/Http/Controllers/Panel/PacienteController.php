<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\GuardarPacienteRequest;
use App\Models\Cita;
use App\Models\Paciente;
use App\Support\Telefono;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PacienteController extends Controller
{
    private const POR_PAGINA = 15;

    private const PESTANAS = ['datos', 'citas', 'documentos'];

    public function index(Request $peticion): View
    {
        $filtros = [
            'q' => mb_substr(trim((string) $peticion->query('q')), 0, 80) ?: null,
            'estado' => array_key_exists((string) $peticion->query('estado'), Paciente::ESTADOS) ? $peticion->query('estado') : null,
            'modalidad' => array_key_exists((string) $peticion->query('modalidad'), Cita::MODALIDADES) ? $peticion->query('modalidad') : null,
            'eliminados' => $peticion->query('eliminados') === '1',
        ];

        $pacientes = Paciente::query()
            ->with(['ultimaCita', 'proximaCita'])
            ->when($filtros['eliminados'], fn ($q) => $q->onlyTrashed())
            ->when($filtros['q'], function ($q, $texto) {
                $digitos = Telefono::normalizar($texto);

                $q->where(function ($q) use ($texto, $digitos) {
                    $q->where('nombre', 'like', "%{$texto}%")
                        ->orWhere('apellidos', 'like', "%{$texto}%")
                        ->orWhere('email', 'like', "%{$texto}%");

                    if (strlen($digitos) >= 3) {
                        $q->orWhere('telefono', 'like', "%{$digitos}%");
                    }
                });
            })
            ->when($filtros['estado'], fn ($q, $estado) => $q->where('estado', $estado))
            ->when($filtros['modalidad'], fn ($q, $modalidad) => $q->whereHas('citas', fn ($c) => $c->where('modalidad', $modalidad)))
            ->orderBy('nombre')
            ->orderBy('apellidos')
            ->paginate(self::POR_PAGINA)
            ->withQueryString();

        return view('panel.pacientes.index', [
            'pacientes' => $pacientes,
            'filtros' => $filtros,
            'estadisticas' => [
                'total' => Paciente::count(),
                'activos' => Paciente::whereHas('citas', fn ($c) => $c->activas()
                    ->whereBetween('fecha', [today()->startOfMonth(), today()->endOfMonth()]))->count(),
                'hoy' => Cita::activas()->whereDate('fecha', today())->distinct('paciente_id')->count('paciente_id'),
                'eliminados' => Paciente::onlyTrashed()->count(),
            ],
        ]);
    }

    public function crear(Request $peticion): View
    {
        return view('panel.pacientes.crear', [
            'paciente' => new Paciente([
                'estado' => 'activo',
                'genero' => 'sin_especificar',
                'telefono' => Telefono::normalizar((string) $peticion->query('telefono')) ?: null,
                'nombre' => mb_substr(trim((string) $peticion->query('nombre')), 0, 120) ?: null,
            ]),
        ]);
    }

    public function guardar(GuardarPacienteRequest $peticion): RedirectResponse
    {
        $datos = $peticion->validated();
        $existente = Paciente::withTrashed()->where('telefono', $datos['telefono'])->first();

        if ($existente) {
            return back()
                ->withInput()
                ->with('paciente_existente', $existente->id)
                ->with('paciente_existente_borrado', $existente->trashed())
                ->with('error', $existente->trashed()
                    ? "Ese teléfono era de {$existente->nombre_completo}, cuya ficha está eliminada."
                    : "Ya tienes a {$existente->nombre_completo} con ese teléfono.");
        }

        $paciente = Paciente::create($datos + ['consentimiento_datos' => (bool) ($datos['consentimiento_datos'] ?? false)]);

        return redirect()
            ->route('panel.pacientes.ver', $paciente)
            ->with('exito', "Paciente {$paciente->nombre_completo} creado.");
    }

    public function ver(Request $peticion, Paciente $paciente): View|RedirectResponse
    {
        // La historia clinica tiene pagina propia (FASE 8), pero se ve como una pestana mas de la ficha.
        if ($peticion->query('pestana') === 'historia') {
            return redirect()->route('panel.pacientes.historia', $paciente);
        }

        $pestana = in_array($peticion->query('pestana'), self::PESTANAS, true) ? $peticion->query('pestana') : 'datos';

        return view('panel.pacientes.ver', [
            'paciente' => $paciente->loadCount('citas'),
            'pestana' => $pestana,
            'citas' => $pestana === 'citas'
                ? $paciente->citas()->orderByDesc('fecha')->orderByDesc('hora_inicio')->paginate(10)->withQueryString()
                : null,
            'proxima' => $paciente->proximaCita,
            'ultima' => $paciente->ultimaCita,
        ]);
    }

    public function editar(Paciente $paciente): View
    {
        return view('panel.pacientes.editar', ['paciente' => $paciente]);
    }

    public function actualizar(GuardarPacienteRequest $peticion, Paciente $paciente): RedirectResponse
    {
        $datos = $peticion->validated();
        $paciente->update($datos + ['consentimiento_datos' => (bool) ($datos['consentimiento_datos'] ?? false)]);

        return redirect()
            ->route('panel.pacientes.ver', $paciente)
            ->with('exito', 'Ficha de '.$paciente->nombre_completo.' guardada.');
    }

    public function eliminar(Paciente $paciente): RedirectResponse
    {
        $nombre = $paciente->nombre_completo;
        $paciente->delete();

        return redirect()
            ->route('panel.pacientes.index')
            ->with('exito', "Ficha de {$nombre} eliminada. Sus citas y su historia siguen guardadas: puedes recuperarla desde «Eliminados».");
    }

    public function restaurar(int $paciente): RedirectResponse
    {
        $modelo = Paciente::onlyTrashed()->findOrFail($paciente);
        $modelo->restore();

        return redirect()
            ->route('panel.pacientes.ver', $modelo)
            ->with('exito', "Ficha de {$modelo->nombre_completo} recuperada.");
    }

    /**
     * Autocompletado del formulario de cita.
     */
    public function buscar(Request $peticion): JsonResponse
    {
        $texto = mb_substr(trim((string) $peticion->query('q')), 0, 60);

        if (mb_strlen($texto) < 2) {
            return response()->json(['pacientes' => []]);
        }

        $digitos = Telefono::normalizar($texto);

        $pacientes = Paciente::query()
            ->where(function ($q) use ($texto, $digitos) {
                $q->where('nombre', 'like', "%{$texto}%")
                    ->orWhere('apellidos', 'like', "%{$texto}%");

                if (strlen($digitos) >= 3) {
                    $q->orWhere('telefono', 'like', "%{$digitos}%");
                }
            })
            ->orderBy('nombre')
            ->limit(8)
            ->get(['id', 'nombre', 'apellidos', 'telefono', 'email', 'motivo_principal']);

        return response()->json([
            'pacientes' => $pacientes->map(fn (Paciente $paciente) => [
                'id' => $paciente->id,
                'nombre' => $paciente->nombre,
                'apellidos' => $paciente->apellidos,
                'nombre_completo' => $paciente->nombre_completo,
                'iniciales' => $paciente->iniciales,
                'telefono' => $paciente->telefono,
                'telefono_texto' => Telefono::formatear($paciente->telefono),
                'email' => $paciente->email,
                'motivo' => $paciente->motivo_principal,
            ])->all(),
        ]);
    }
}
