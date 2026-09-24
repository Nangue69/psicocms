<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\GuardarEmailRequest;
use App\Mail\CorreoDePrueba;
use App\Services\AjustesService;
use App\Services\CorreoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EmailController extends Controller
{
    private const CLAVES = [
        'smtp_activo', 'smtp_host', 'smtp_puerto', 'smtp_cifrado',
        'smtp_usuario', 'smtp_remitente_nombre', 'email_notificaciones', 'notificar_nueva_cita',
    ];

    public function __construct(private AjustesService $ajustes, private CorreoService $correo) {}

    public function index(): View
    {
        return view('panel.config.email', [
            'ajustes' => $this->ajustes->todos(),
            'tienePassword' => (bool) $this->ajustes->obtener('smtp_password'),
            'destinatario' => $this->correo->destinatario(),
            'listo' => $this->correo->activo(),
        ]);
    }

    public function guardar(GuardarEmailRequest $peticion): RedirectResponse
    {
        $datos = $peticion->safe()->only(self::CLAVES);
        $datos['smtp_activo'] = (bool) $datos['smtp_activo'];
        $datos['notificar_nueva_cita'] = (bool) $datos['notificar_nueva_cita'];

        $this->ajustes->guardarVarios($datos, 'email');

        // En blanco significa «deja la que ya tenía», no «bórrala»
        if ($peticion->filled('smtp_password')) {
            $this->ajustes->guardar('smtp_password', CorreoService::cifrar($peticion->input('smtp_password')), 'email');
        }

        return redirect()
            ->route('panel.config.email')
            ->with('exito', 'Configuración de correo guardada.');
    }

    public function probar(): RedirectResponse
    {
        $destinatario = $this->correo->destinatario();

        if (! $destinatario) {
            return redirect()
                ->route('panel.config.email')
                ->with('error', 'Antes de probar, guarda tu dirección de correo.');
        }

        $fallo = $this->correo->enviarComprobando(
            $destinatario,
            new CorreoDePrueba((string) $this->ajustes->obtener('psicologa_nombre_publico'))
        );

        if ($fallo) {
            return redirect()
                ->route('panel.config.email')
                ->with('error', 'No hemos podido enviarlo: '.$this->enCristiano($fallo));
        }

        return redirect()
            ->route('panel.config.email')
            ->with('exito', "Correo de prueba enviado a {$destinatario}. Míralo en tu bandeja de entrada.");
    }

    /**
     * Los errores de SMTP son crípticos: se traducen los tres habituales.
     */
    private function enCristiano(string $fallo): string
    {
        return match (true) {
            str_contains($fallo, '535') || stripos($fallo, 'authenticat') !== false => 'Gmail no ha aceptado la contraseña. Revisa que sea una contraseña de aplicación de 16 letras, sin espacios.',
            stripos($fallo, 'connection') !== false || stripos($fallo, 'timed out') !== false => 'No se ha podido conectar con el servidor. Comprueba el servidor y el puerto, o si tu conexión bloquea el envío de correo.',
            stripos($fallo, 'certificate') !== false => 'Hay un problema con el certificado de seguridad del servidor de correo.',
            default => $fallo,
        };
    }
}
