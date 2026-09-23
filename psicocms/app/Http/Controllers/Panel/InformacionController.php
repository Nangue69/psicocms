<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\GuardarInformacionRequest;
use App\Models\ImagenWeb;
use App\Services\AjustesService;
use App\Services\ImagenService;
use App\Support\HtmlSeguro;
use App\Support\Imagenes;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InformacionController extends Controller
{
    public const PESTANAS = [
        'identidad' => ['titulo' => 'Identidad', 'icono' => 'fa-regular fa-id-card'],
        'contacto' => ['titulo' => 'Contacto', 'icono' => 'fa-solid fa-phone'],
        'sobre-mi' => ['titulo' => 'Sobre mí', 'icono' => 'fa-regular fa-user'],
        'seo' => ['titulo' => 'Google y SEO', 'icono' => 'fa-brands fa-google'],
    ];

    /** Claves de `ajustes` que guarda cada pestaña, con su grupo. */
    public const CAMPOS = [
        'identidad' => [
            'grupo' => 'identidad',
            'claves' => ['psicologa_nombre_publico', 'eslogan', 'palabra_destacada', 'numero_colegiado', 'descripcion_corta'],
        ],
        'contacto' => [
            'grupo' => 'contacto',
            'claves' => ['telefono_citas', 'whatsapp', 'email_citas', 'direccion', 'ciudad', 'codigo_postal', 'mapa_url', 'horario_atencion'],
        ],
        'sobre-mi' => [
            'grupo' => 'identidad',
            'claves' => ['sobre_mi', 'formacion', 'enfoque_terapeutico', 'anios_experiencia'],
        ],
        'seo' => [
            'grupo' => 'seo',
            'claves' => ['seo_titulo', 'seo_descripcion', 'seo_google_verificacion', 'seo_robots'],
        ],
    ];

    private const CON_HTML = ['sobre_mi', 'formacion', 'enfoque_terapeutico'];

    public function __construct(private AjustesService $ajustes, private ImagenService $imagenes) {}

    public function index(Request $peticion): View
    {
        $pestana = array_key_exists((string) $peticion->query('pestana'), self::PESTANAS)
            ? $peticion->query('pestana')
            : 'identidad';

        return view('panel.web.informacion', [
            'pestana' => $pestana,
            'ajustes' => $this->ajustes->todos(),
            'foto' => Imagenes::url(ImagenWeb::where('clave', 'hero_retrato')->value('ruta')),
        ]);
    }

    public function guardar(GuardarInformacionRequest $peticion, string $pestana): JsonResponse|RedirectResponse
    {
        $datos = $peticion->validated();
        $grupo = self::CAMPOS[$pestana]['grupo'];

        foreach (self::CAMPOS[$pestana]['claves'] as $clave) {
            $valor = $datos[$clave] ?? '';
            $this->ajustes->guardar(
                $clave,
                in_array($clave, self::CON_HTML, true) ? HtmlSeguro::limpiar($valor) : $valor,
                $grupo,
                in_array($clave, self::CON_HTML, true) ? 'html' : 'texto'
            );
        }

        if ($peticion->hasFile('foto')) {
            $this->guardarFoto($peticion);
        }

        $mensaje = 'Cambios guardados. Ya se ven en tu web.';

        if ($peticion->expectsJson()) {
            return response()->json(['mensaje' => $mensaje, 'foto' => $this->fotoActual()]);
        }

        return redirect()
            ->route('panel.web.informacion', ['pestana' => $pestana])
            ->with('exito', $mensaje);
    }

    private function guardarFoto(GuardarInformacionRequest $peticion): void
    {
        $anterior = ImagenWeb::where('clave', 'hero_retrato')->first();
        $ruta = Imagenes::guardar($peticion->file('foto'), 'web');
        $alt = (string) $this->ajustes->obtener('psicologa_nombre_publico');

        ImagenWeb::updateOrCreate(['clave' => 'hero_retrato'], ['ruta' => $ruta, 'alt' => $alt]);

        // «Sobre mi» solo la hereda mientras no tenga una foto elegida a proposito en Gestion web › Imagenes
        $sobreMi = ImagenWeb::where('clave', 'sobre_mi_foto')->first();

        if (! $sobreMi || ! $anterior || $sobreMi->ruta === $anterior->ruta) {
            ImagenWeb::updateOrCreate(['clave' => 'sobre_mi_foto'], ['ruta' => $ruta, 'alt' => $alt]);
        }

        if ($anterior && $anterior->ruta !== $ruta && ImagenWeb::where('ruta', $anterior->ruta)->doesntExist()) {
            Imagenes::borrar($anterior->ruta);
        }

        $this->imagenes->olvidar();
    }

    private function fotoActual(): ?string
    {
        return Imagenes::url(ImagenWeb::where('clave', 'hero_retrato')->value('ruta'));
    }
}
