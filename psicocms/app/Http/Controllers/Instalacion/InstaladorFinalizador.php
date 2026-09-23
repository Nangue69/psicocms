<?php

namespace App\Http\Controllers\Instalacion;

use App\Models\Especialidad;
use App\Models\ImagenWeb;
use App\Models\Plan;
use App\Models\Psicologa;
use App\Models\Servicio;
use App\Services\AjustesService;
use App\Services\ImagenService;
use App\Services\TemaService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Vuelca en base de datos todo lo recogido por el asistente, en una sola transaccion.
 */
class InstaladorFinalizador
{
    public function __construct(
        private AjustesService $ajustes,
        private TemaService $temas,
        private ImagenService $imagenes,
    ) {}

    public function ejecutar(array $datos): Psicologa
    {
        $cuenta = $datos['paso2'] ?? [];
        $publica = $datos['paso3'] ?? [];
        $foto = $datos['paso4'] ?? [];
        $tema = $datos['paso5'] ?? [];

        return DB::transaction(function () use ($cuenta, $publica, $foto, $tema) {
            $psicologa = $this->crearPsicologa($cuenta);

            $this->guardarInformacionPublica($psicologa, $publica);
            $this->guardarServicios($publica['servicios'] ?? []);
            $this->guardarEspecialidades($publica['especialidades'] ?? []);
            $this->guardarPlanes($publica['planes'] ?? []);
            $this->guardarFoto($foto['foto'] ?? null);

            $this->temas->activar(
                $tema['tema'] ?? TemaService::TEMA_POR_DEFECTO,
                $tema['modo'] ?? TemaService::MODO_POR_DEFECTO
            );

            $this->ajustes->limpiarCache();

            return $psicologa;
        });
    }

    private function crearPsicologa(array $cuenta): Psicologa
    {
        return Psicologa::create([
            'nombre' => $cuenta['nombre'] ?? '',
            'apellidos' => $cuenta['apellidos'] ?? null,
            'email' => $cuenta['email'] ?? '',
            'telefono' => $cuenta['telefono'] ?? '',
            'password' => $cuenta['password'] ?? Str::random(32),
        ]);
    }

    private function guardarInformacionPublica(Psicologa $psicologa, array $publica): void
    {
        $this->ajustes->guardarVarios([
            'psicologa_nombre_publico' => $psicologa->nombre_completo,
            'eslogan' => $publica['eslogan'] ?? '',
            'palabra_destacada' => $publica['palabra_destacada'] ?? '',
            'numero_colegiado' => $publica['numero_colegiado'] ?? '',
            'sobre_mi' => $publica['sobre_mi'] ?? '',
        ], 'identidad');

        $this->ajustes->guardarVarios([
            'telefono_citas' => $publica['telefono_citas'] ?? '',
            'whatsapp' => $publica['whatsapp'] ?: ($publica['telefono_citas'] ?? ''),
            'email_citas' => $publica['email_citas'] ?? '',
            'direccion' => $publica['direccion'] ?? '',
            'ciudad' => $publica['ciudad'] ?? '',
            'horario_atencion' => $publica['horario_atencion'] ?? '',
        ], 'contacto');

        $this->ajustes->guardarVarios([
            'seo_titulo' => trim($psicologa->nombre_completo.' · '.($publica['descripcion_corta'] ?? 'Psicología y asesoramiento')),
            'seo_descripcion' => Str::limit(strip_tags($publica['sobre_mi'] ?? $publica['eslogan'] ?? ''), 155),
        ], 'seo');
    }

    private function guardarServicios(array $servicios): void
    {
        $orden = 0;

        foreach ($servicios as $servicio) {
            $titulo = trim($servicio['titulo'] ?? '');

            if ($titulo === '') {
                continue;
            }

            Servicio::create([
                'titulo' => $titulo,
                'slug' => $this->slugUnico(Servicio::class, $titulo),
                'descripcion_corta' => $servicio['descripcion'] ?? null,
                'descripcion' => $servicio['descripcion'] ?? null,
                'icono' => $servicio['icono'] ?: 'fa-solid fa-heart',
                'orden' => $orden++,
                'activo' => true,
            ]);
        }
    }

    private function guardarEspecialidades(array $especialidades): void
    {
        $nombres = array_filter(array_map('trim', $especialidades));

        if (! $nombres) {
            return;
        }

        // Las del asistente mandan sobre las de ejemplo del seeder.
        Especialidad::query()->delete();

        foreach (array_values($nombres) as $orden => $nombre) {
            Especialidad::create([
                'nombre' => $nombre,
                'icono' => 'fa-solid fa-check',
                'orden' => $orden,
                'activa' => true,
            ]);
        }
    }

    private function guardarPlanes(array $planes): void
    {
        $iconos = ['online' => 'fa-solid fa-video', 'presencial' => 'fa-solid fa-couch'];
        $orden = 0;

        foreach (['online', 'presencial'] as $modalidad) {
            $plan = $planes[$modalidad] ?? [];
            $precio = $plan['precio'] ?? null;

            if ($precio === null || $precio === '') {
                continue;
            }

            Plan::create([
                'nombre' => $plan['nombre'] ?: ('Sesión '.$modalidad),
                'modalidad' => $modalidad,
                'precio' => (float) $precio,
                'periodo' => $plan['periodo'] ?: 'sesión',
                'caracteristicas' => [],
                'icono' => $iconos[$modalidad],
                'destacado' => $modalidad === 'online',
                'orden' => $orden++,
                'activo' => true,
            ]);
        }
    }

    private function guardarFoto(?string $ruta): void
    {
        if (! $ruta) {
            return;
        }

        foreach (['hero_retrato', 'sobre_mi_foto'] as $clave) {
            ImagenWeb::updateOrCreate(
                ['clave' => $clave],
                ['ruta' => $ruta, 'alt' => 'Foto de la psicóloga']
            );
        }

        $this->imagenes->olvidar();
    }

    private function slugUnico(string $modelo, string $titulo): string
    {
        $base = Str::slug($titulo) ?: Str::random(8);
        $slug = $base;
        $sufijo = 2;

        while ($modelo::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$sufijo++;
        }

        return $slug;
    }
}
