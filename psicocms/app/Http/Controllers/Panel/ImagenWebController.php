<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\GuardarImagenWebRequest;
use App\Services\ImagenService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\View\View;

class ImagenWebController extends Controller
{
    public function __construct(private ImagenService $imagenes) {}

    public function index(): View
    {
        return view('panel.web.imagenes', ['grupos' => $this->imagenes->catalogo()]);
    }

    public function guardar(GuardarImagenWebRequest $peticion, string $clave): RedirectResponse
    {
        $archivo = $peticion->file('imagen');
        $this->imagenes->guardar($clave, $archivo, $peticion->input('alt'));

        return redirect()
            ->route('panel.web.imagenes')
            ->with('exito', '«'.$this->imagenes->datos($clave)['nombre'].'» actualizada. Ya se ve en tu web.')
            ->with('aviso', $this->avisoImagenPequena($clave, $archivo));
    }

    public function restaurar(string $clave): RedirectResponse
    {
        if (! $this->imagenes->existe($clave)) {
            abort(404);
        }

        $this->imagenes->restaurar($clave);

        return redirect()
            ->route('panel.web.imagenes')
            ->with('exito', 'Hemos vuelto a la imagen de ejemplo de «'.$this->imagenes->datos($clave)['nombre'].'».');
    }

    /**
     * La imagen se acepta aunque sea pequeña, pero se avisa de que puede verse borrosa.
     */
    private function avisoImagenPequena(string $clave, ?UploadedFile $imagen): ?string
    {
        if (! $imagen) {
            return null;
        }

        $recomendado = $this->imagenes->datos($clave)['ancho_recomendado'];
        $medidas = @getimagesize($imagen->getRealPath());

        if (! $medidas || $medidas[0] >= $recomendado) {
            return null;
        }

        return "La imagen mide {$medidas[0]} px de ancho: en pantallas grandes puede verse borrosa. "
            ."Lo ideal son {$recomendado} px o más.";
    }
}
