<?php

namespace App\Services;

use App\Models\Articulo;
use App\Models\Cita;
use App\Models\Faq;
use App\Models\Paciente;
use App\Models\Servicio;
use App\Models\SesionHistoria;
use App\Support\Telefono;
use Illuminate\Support\Str;

/**
 * Buscador general del panel: mira en todo lo que la psicologa guarda y devuelve
 * los resultados agrupados por tipo, cada uno con su enlace directo.
 */
class BuscadorService
{
    private const POR_TIPO = 5;

    public const TIPOS = [
        'pacientes' => ['nombre' => 'Pacientes', 'icono' => 'fa-regular fa-user'],
        'citas' => ['nombre' => 'Citas', 'icono' => 'fa-regular fa-calendar-check'],
        'historias' => ['nombre' => 'Anotaciones de sesión', 'icono' => 'fa-regular fa-file-lines'],
        'articulos' => ['nombre' => 'Artículos del blog', 'icono' => 'fa-regular fa-newspaper'],
        'faqs' => ['nombre' => 'Preguntas frecuentes', 'icono' => 'fa-regular fa-circle-question'],
        'servicios' => ['nombre' => 'Servicios', 'icono' => 'fa-solid fa-hand-holding-heart'],
    ];

    public function buscar(string $texto, ?string $tipo = null): array
    {
        $texto = trim($texto);

        if (mb_strlen($texto) < 2) {
            return ['total' => 0, 'grupos' => [], 'conteos' => []];
        }

        $grupos = collect(self::TIPOS)
            ->keys()
            ->mapWithKeys(fn (string $clave) => [$clave => $this->{'buscar'.Str::studly($clave)}($texto)])
            ->filter(fn (array $resultados) => $resultados !== [])
            ->all();

        $conteos = array_map('count', $grupos);

        if ($tipo && isset($grupos[$tipo])) {
            $grupos = [$tipo => $grupos[$tipo]];
        }

        return [
            'total' => array_sum($conteos),
            'grupos' => $grupos,
            'conteos' => $conteos,
        ];
    }

    private function buscarPacientes(string $texto): array
    {
        $telefono = Telefono::normalizar($texto);

        return Paciente::query()
            ->where(function ($consulta) use ($texto, $telefono) {
                $consulta->where('nombre', 'like', "%{$texto}%")
                    ->orWhere('apellidos', 'like', "%{$texto}%")
                    ->orWhere('email', 'like', "%{$texto}%")
                    ->orWhere('motivo_principal', 'like', "%{$texto}%");

                if ($telefono !== '') {
                    $consulta->orWhere('telefono', 'like', "%{$telefono}%");
                }
            })
            ->orderBy('nombre')
            ->limit(self::POR_TIPO)
            ->get()
            ->map(fn (Paciente $paciente) => [
                'titulo' => $paciente->nombre_completo,
                'detalle' => Telefono::formatear($paciente->telefono),
                'extra' => $paciente->motivo_principal,
                'url' => route('panel.pacientes.ver', $paciente),
            ])
            ->all();
    }

    private function buscarCitas(string $texto): array
    {
        return Cita::query()
            ->with('paciente')
            ->where(function ($consulta) use ($texto) {
                $consulta->where('motivo', 'like', "%{$texto}%")
                    ->orWhere('notas_internas', 'like', "%{$texto}%")
                    ->orWhereHas('paciente', fn ($paciente) => $paciente
                        ->where('nombre', 'like', "%{$texto}%")
                        ->orWhere('apellidos', 'like', "%{$texto}%")
                        ->orWhere('telefono', 'like', "%{$texto}%"));
            })
            ->orderByDesc('fecha')
            ->orderByDesc('hora_inicio')
            ->limit(self::POR_TIPO)
            ->get()
            ->map(fn (Cita $cita) => [
                'titulo' => $cita->paciente?->nombre_completo ?? 'Cita',
                'detalle' => $cita->fecha->translatedFormat('j \d\e F \d\e Y').' · '.substr((string) $cita->hora_inicio, 0, 5),
                'extra' => $cita->motivo,
                'url' => route('panel.citas.editar', $cita),
            ])
            ->all();
    }

    private function buscarHistorias(string $texto): array
    {
        return SesionHistoria::query()
            ->with('paciente')
            ->where(fn ($consulta) => $consulta
                ->where('titulo', 'like', "%{$texto}%")
                ->orWhere('contenido', 'like', "%{$texto}%"))
            ->orderByDesc('fecha')
            ->limit(self::POR_TIPO)
            ->get()
            ->map(fn (SesionHistoria $sesion) => [
                'titulo' => $sesion->titulo ?: 'Sesión del '.$sesion->fecha->translatedFormat('j \d\e F'),
                'detalle' => $sesion->paciente?->nombre_completo,
                'extra' => Str::limit(trim(strip_tags((string) $sesion->contenido)), 120),
                'url' => $sesion->paciente ? route('panel.pacientes.historia', $sesion->paciente) : null,
            ])
            ->filter(fn (array $resultado) => $resultado['url'] !== null)
            ->values()
            ->all();
    }

    private function buscarArticulos(string $texto): array
    {
        return Articulo::query()
            ->with('categoria')
            ->where(fn ($consulta) => $consulta
                ->where('titulo', 'like', "%{$texto}%")
                ->orWhere('extracto', 'like', "%{$texto}%")
                ->orWhere('contenido', 'like', "%{$texto}%"))
            ->orderByDesc('created_at')
            ->limit(self::POR_TIPO)
            ->get()
            ->map(fn (Articulo $articulo) => [
                'titulo' => $articulo->titulo,
                'detalle' => $articulo->categoria?->nombre,
                'extra' => $articulo->extracto ?: Str::limit(trim(strip_tags((string) $articulo->contenido)), 120),
                'url' => route('panel.blog.articulos.editar', $articulo),
            ])
            ->all();
    }

    private function buscarFaqs(string $texto): array
    {
        return Faq::query()
            ->where(fn ($consulta) => $consulta
                ->where('pregunta', 'like', "%{$texto}%")
                ->orWhere('respuesta', 'like', "%{$texto}%"))
            ->orderBy('orden')
            ->limit(self::POR_TIPO)
            ->get()
            ->map(fn (Faq $faq) => [
                'titulo' => $faq->pregunta,
                'detalle' => $faq->activa ? 'Visible en tu web' : 'Oculta',
                'extra' => Str::limit(trim(strip_tags((string) $faq->respuesta)), 120),
                'url' => route('panel.faqs'),
            ])
            ->all();
    }

    private function buscarServicios(string $texto): array
    {
        return Servicio::query()
            ->where(fn ($consulta) => $consulta
                ->where('titulo', 'like', "%{$texto}%")
                ->orWhere('descripcion_corta', 'like', "%{$texto}%")
                ->orWhere('descripcion', 'like', "%{$texto}%"))
            ->orderBy('orden')
            ->limit(self::POR_TIPO)
            ->get()
            ->map(fn (Servicio $servicio) => [
                'titulo' => $servicio->titulo,
                'detalle' => $servicio->activo ? 'Visible en tu web' : 'Oculto',
                'extra' => $servicio->descripcion_corta,
                'url' => route('panel.web.servicios.editar', $servicio),
            ])
            ->all();
    }
}
