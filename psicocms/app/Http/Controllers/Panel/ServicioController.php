<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\GuardarServicioRequest;
use App\Http\Requests\Panel\OrdenarRequest;
use App\Models\Servicio;
use App\Support\Imagenes;
use App\Support\Slug;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ServicioController extends Controller
{
    public function index(): View
    {
        return view('panel.web.servicios.index', [
            'servicios' => Servicio::orderBy('orden')->orderBy('id')->get(),
        ]);
    }

    public function crear(): View
    {
        return view('panel.web.servicios.crear', [
            'servicio' => new Servicio(['activo' => true, 'icono' => 'fa-solid fa-heart']),
        ]);
    }

    public function guardar(GuardarServicioRequest $peticion): RedirectResponse
    {
        $servicio = new Servicio(['orden' => (int) Servicio::max('orden') + 1]);
        $this->rellenar($servicio, $peticion);

        return redirect()
            ->route('panel.web.servicios')
            ->with('exito', "Servicio «{$servicio->titulo}» creado.");
    }

    public function editar(Servicio $servicio): View
    {
        return view('panel.web.servicios.editar', ['servicio' => $servicio]);
    }

    public function actualizar(GuardarServicioRequest $peticion, Servicio $servicio): RedirectResponse
    {
        $this->rellenar($servicio, $peticion);

        return redirect()
            ->route('panel.web.servicios')
            ->with('exito', 'Servicio guardado.');
    }

    public function eliminar(Servicio $servicio): RedirectResponse
    {
        $titulo = $servicio->titulo;
        $imagen = $servicio->imagen;
        $servicio->delete();
        Imagenes::borrar($imagen);

        return redirect()
            ->route('panel.web.servicios')
            ->with('exito', "Servicio «{$titulo}» eliminado.");
    }

    public function ordenar(OrdenarRequest $peticion): JsonResponse
    {
        DB::transaction(function () use ($peticion) {
            foreach (array_values($peticion->validated('orden')) as $posicion => $id) {
                Servicio::whereKey($id)->update(['orden' => $posicion + 1]);
            }
        });

        return response()->json(['mensaje' => 'Orden de los servicios guardado.']);
    }

    private function rellenar(Servicio $servicio, GuardarServicioRequest $peticion): void
    {
        $datos = $peticion->validated();
        $anterior = $servicio->imagen;

        $servicio->fill([
            'titulo' => $datos['titulo'],
            'slug' => Slug::unico($datos['titulo'], Servicio::class, $servicio->id, 'servicio'),
            'descripcion_corta' => $datos['descripcion_corta'] ?? null,
            'descripcion' => $datos['descripcion'] ?? null,
            'icono' => $datos['icono'],
            'activo' => $peticion->boolean('activo'),
        ]);

        if ($peticion->hasFile('imagen')) {
            $servicio->imagen = Imagenes::guardarRecortada($peticion->file('imagen'), 'web', 4 / 3, 1200);
        } elseif ($peticion->boolean('quitar_imagen')) {
            $servicio->imagen = null;
        }

        $servicio->save();

        if ($anterior && $anterior !== $servicio->imagen) {
            Imagenes::borrar($anterior);
        }
    }
}
