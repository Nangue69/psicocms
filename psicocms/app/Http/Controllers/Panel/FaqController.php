<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\GuardarFaqRequest;
use App\Http\Requests\Panel\OrdenarFaqsRequest;
use App\Models\Faq;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function index(Request $peticion): View
    {
        $texto = mb_substr(trim((string) $peticion->query('q')), 0, 80) ?: null;

        $faqs = Faq::query()
            ->when($texto, fn ($q, $texto) => $q->where(fn ($q) => $q
                ->where('pregunta', 'like', "%{$texto}%")
                ->orWhere('respuesta', 'like', "%{$texto}%")))
            ->orderBy('orden')
            ->orderBy('id')
            ->get();

        return view('panel.faqs.index', [
            'faqs' => $faqs,
            'q' => $texto,
            'totales' => [
                'total' => Faq::count(),
                'activas' => Faq::where('activa', true)->count(),
            ],
        ]);
    }

    public function crear(): View
    {
        return view('panel.faqs.crear', ['faq' => new Faq(['activa' => true])]);
    }

    public function guardar(GuardarFaqRequest $peticion): RedirectResponse
    {
        $faq = Faq::create($peticion->validated() + [
            'activa' => $peticion->boolean('activa'),
            'orden' => (int) Faq::max('orden') + 1,
        ]);

        return redirect()
            ->route('panel.faqs')
            ->with('exito', "Pregunta «{$faq->pregunta}» creada.");
    }

    public function editar(Faq $faq): View
    {
        return view('panel.faqs.editar', ['faq' => $faq]);
    }

    public function actualizar(GuardarFaqRequest $peticion, Faq $faq): RedirectResponse
    {
        $faq->update($peticion->validated() + ['activa' => $peticion->boolean('activa')]);

        return redirect()
            ->route('panel.faqs')
            ->with('exito', 'Pregunta guardada.');
    }

    public function eliminar(Faq $faq): RedirectResponse
    {
        $pregunta = $faq->pregunta;
        $faq->delete();

        return redirect()
            ->route('panel.faqs')
            ->with('exito', "Pregunta «{$pregunta}» eliminada.");
    }

    /**
     * Mostrar u ocultar una pregunta en la web, sin recargar.
     */
    public function activa(Faq $faq): JsonResponse
    {
        $faq->update(['activa' => ! $faq->activa]);

        return response()->json([
            'activa' => $faq->activa,
            'mensaje' => $faq->activa
                ? 'La pregunta se verá en tu web.'
                : 'La pregunta deja de verse en tu web.',
        ]);
    }

    public function ordenar(OrdenarFaqsRequest $peticion): JsonResponse
    {
        DB::transaction(function () use ($peticion) {
            foreach (array_values($peticion->validated('orden')) as $posicion => $id) {
                Faq::whereKey($id)->update(['orden' => $posicion + 1]);
            }
        });

        return response()->json(['mensaje' => 'Orden de las preguntas guardado.']);
    }
}
