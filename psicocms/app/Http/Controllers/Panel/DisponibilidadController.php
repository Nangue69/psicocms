<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\GuardarDisponibilidadRequest;
use App\Http\Requests\Panel\ModalidadRequest;
use App\Http\Requests\Panel\ModoVacacionesRequest;
use App\Models\PeriodoVacaciones;
use App\Services\AjustesService;
use App\Services\DisponibilidadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DisponibilidadController extends Controller
{
    public function __construct(private DisponibilidadService $disponibilidad) {}

    public function index(Request $peticion): View
    {
        $modalidad = array_key_exists($peticion->query('modalidad'), DisponibilidadService::MODALIDADES)
            ? $peticion->query('modalidad')
            : 'online';

        return view('panel.disponibilidad.index', [
            'modalidad' => $modalidad,
            'config' => $this->disponibilidad->config($modalidad),
            'rejilla' => $this->disponibilidad->rejillaSemanal($modalidad),
            'modoVacaciones' => $this->disponibilidad->modoVacaciones(),
            'vueltaVacaciones' => $this->disponibilidad->modoVacaciones() ? $this->disponibilidad->vueltaDeVacaciones() : null,
            'periodos' => PeriodoVacaciones::query()
                ->whereDate('fecha_fin', '>=', today())
                ->orderBy('fecha_inicio')
                ->get(),
            'porReconfigurar' => $this->disponibilidad->modalidadesPorReconfigurar(),
        ]);
    }

    public function guardar(GuardarDisponibilidadRequest $peticion): RedirectResponse
    {
        $datos = $peticion->validated();
        $modalidad = $datos['modalidad'];

        $resultado = $this->disponibilidad->guardarConfiguracion($modalidad, $datos, $datos['slots'] ?? []);

        $mensaje = "Disponibilidad {$modalidad} guardada: {$resultado['huecos']} huecos a la semana.";

        if ($resultado['cambio_ritmo']) {
            $mensaje .= ' Como has cambiado la duración o el horario, revisa tus huecos de la semana.';

            if ($resultado['descartados'] > 0) {
                $mensaje .= " {$resultado['descartados']} huecos que tenías marcados ya no encajaban y se han quitado.";
            }
        }

        return redirect()
            ->route('panel.disponibilidad', ['modalidad' => $modalidad])
            ->with($resultado['cambio_ritmo'] ? 'aviso' : 'exito', $mensaje);
    }

    public function confirmarHuecos(ModalidadRequest $peticion): RedirectResponse
    {
        $modalidad = $peticion->validated('modalidad');
        $this->disponibilidad->confirmarHuecos($modalidad);

        return redirect()
            ->route('panel.disponibilidad', ['modalidad' => $modalidad])
            ->with('exito', "Perfecto: tus huecos {$modalidad} quedan confirmados.");
    }

    public function modoVacaciones(ModoVacacionesRequest $peticion, AjustesService $ajustes): JsonResponse|RedirectResponse
    {
        $activo = $peticion->boolean('activo');
        $hasta = $activo ? $peticion->validated('hasta') : null;

        $ajustes->guardar('modo_vacaciones', $activo, 'disponibilidad');
        $ajustes->guardar('modo_vacaciones_hasta', $hasta ?? '', 'disponibilidad');
        $this->disponibilidad->olvidar();

        $vuelta = $this->disponibilidad->vueltaDeVacaciones();
        $vueltaTexto = $vuelta?->translatedFormat('l j \d\e F');

        $mensaje = match (true) {
            ! $activo => 'Modo vacaciones desactivado: tu web vuelve a aceptar reservas.',
            $vuelta !== null => "Modo vacaciones activado hasta tu vuelta el {$vueltaTexto}: esos días no se pueden reservar, "
                .'pero ya se puede reservar a partir de esa fecha. Las citas que ya tienes se mantienen.',
            default => 'Modo vacaciones activado sin fecha de vuelta: tu web deja de aceptar reservas nuevas hasta que lo desactives. '
                .'Las citas que ya tienes se mantienen.',
        };

        if ($peticion->expectsJson()) {
            return response()->json([
                'activo' => $activo,
                'hasta' => $vuelta?->toDateString(),
                'estado' => $this->textoEstadoVacaciones($activo, $vueltaTexto),
                'aviso' => $this->textoAvisoVacaciones($vueltaTexto),
                'mensaje' => $mensaje,
            ]);
        }

        return back()->with('exito', $mensaje);
    }

    public static function textoEstadoVacaciones(bool $activo, ?string $vueltaTexto): string
    {
        if (! $activo) {
            return 'Aceptando reservas';
        }

        return $vueltaTexto ? "Reservas pausadas hasta el {$vueltaTexto}" : 'Reservas pausadas sin fecha de vuelta';
    }

    public static function textoAvisoVacaciones(?string $vueltaTexto): string
    {
        return $vueltaTexto
            ? "Hasta el {$vueltaTexto} no se aceptan reservas; a partir de ese día, sí. Las citas que ya tienes se mantienen."
            : 'Tu web no acepta reservas nuevas hasta que lo desactives. Las citas que ya tienes se mantienen.';
    }
}
