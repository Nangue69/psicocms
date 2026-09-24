<?php

namespace App\Services;

use Illuminate\Contracts\Mail\Mailable;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Envio de correo con los datos que la psicologa ha puesto en el panel.
 * La contrasena de aplicacion se guarda cifrada y solo se descifra aqui, al configurar el mailer.
 */
class CorreoService
{
    public function __construct(private AjustesService $ajustes) {}

    public function activo(): bool
    {
        return $this->ajustes->booleano('smtp_activo')
            && $this->ajustes->obtener('smtp_usuario')
            && $this->ajustes->obtener('smtp_password');
    }

    /** A donde llegan los avisos: el mismo correo con el que se envian. */
    public function destinatario(): ?string
    {
        return $this->ajustes->obtener('email_notificaciones')
            ?: ($this->ajustes->obtener('smtp_usuario') ?: null);
    }

    public function avisaDeNuevasCitas(): bool
    {
        return $this->activo() && $this->ajustes->booleano('notificar_nueva_cita', true);
    }

    public static function cifrar(?string $password): string
    {
        return $password ? Crypt::encryptString($password) : '';
    }

    public function descifrar(): ?string
    {
        $guardada = (string) $this->ajustes->obtener('smtp_password');

        if ($guardada === '') {
            return null;
        }

        try {
            return Crypt::decryptString($guardada);
        } catch (\Throwable $error) {
            Log::warning('No se ha podido descifrar la contraseña de correo.');

            return null;
        }
    }

    /**
     * Deja el mailer «psicocms» listo con los datos del panel, para este envio.
     */
    public function configurar(): bool
    {
        $password = $this->descifrar();
        $usuario = (string) $this->ajustes->obtener('smtp_usuario');

        if (! $password || ! $usuario) {
            return false;
        }

        Config::set('mail.mailers.psicocms', [
            'transport' => 'smtp',
            'host' => (string) $this->ajustes->obtener('smtp_host', 'smtp.gmail.com'),
            'port' => (int) $this->ajustes->obtener('smtp_puerto', 587),
            'encryption' => (string) $this->ajustes->obtener('smtp_cifrado', 'tls') ?: null,
            'username' => $usuario,
            'password' => $password,
            'timeout' => 15,
        ]);

        Config::set('mail.from', [
            'address' => $usuario,
            'name' => (string) $this->ajustes->obtener('smtp_remitente_nombre')
                ?: (string) $this->ajustes->obtener('psicologa_nombre_publico', 'PsicoCMS'),
        ]);

        return true;
    }

    /**
     * Envia sin que un fallo de correo pueda romper lo que estaba haciendo la psicologa:
     * devuelve false y lo deja escrito en el log.
     */
    public function enviar(string $destinatario, Mailable $mensaje): bool
    {
        if (! $this->configurar()) {
            return false;
        }

        try {
            Mail::mailer('psicocms')->to($destinatario)->send($mensaje);

            return true;
        } catch (\Throwable $error) {
            Log::error('Fallo al enviar un correo: '.$error->getMessage());

            return false;
        }
    }

    /**
     * Igual que enviar(), pero deja salir el motivo del fallo para poder enseñarlo
     * en el boton «Enviar email de prueba».
     */
    public function enviarComprobando(string $destinatario, Mailable $mensaje): ?string
    {
        if (! $this->configurar()) {
            return 'Faltan el correo o la contraseña de aplicación.';
        }

        try {
            Mail::mailer('psicocms')->to($destinatario)->send($mensaje);

            return null;
        } catch (\Throwable $error) {
            Log::error('Fallo al enviar el correo de prueba: '.$error->getMessage());

            return $error->getMessage();
        }
    }
}
