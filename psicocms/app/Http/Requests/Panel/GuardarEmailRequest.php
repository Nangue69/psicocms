<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GuardarEmailRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'smtp_usuario' => trim((string) $this->input('smtp_usuario')),
            'smtp_host' => trim((string) $this->input('smtp_host')) ?: 'smtp.gmail.com',
            'email_notificaciones' => trim((string) $this->input('email_notificaciones')) ?: null,
            // La contrasena llega en blanco cuando no se quiere cambiar
            'smtp_password' => trim((string) $this->input('smtp_password')),
        ]);
    }

    public function rules(): array
    {
        return [
            'smtp_activo' => ['required', 'boolean'],
            'smtp_host' => ['required', 'string', 'max:120'],
            'smtp_puerto' => ['required', 'integer', 'min:1', 'max:65535'],
            'smtp_cifrado' => ['required', Rule::in(['tls', 'ssl'])],
            'smtp_usuario' => ['nullable', 'email', 'max:190', 'required_if:smtp_activo,1'],
            'smtp_password' => ['nullable', 'string', 'max:190'],
            'smtp_remitente_nombre' => ['nullable', 'string', 'max:120'],
            'email_notificaciones' => ['nullable', 'email', 'max:190'],
            'notificar_nueva_cita' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'smtp_usuario.required_if' => 'Para activar los avisos necesitas indicar tu dirección de Gmail.',
            'smtp_usuario.email' => 'Escribe una dirección de correo válida.',
            'email_notificaciones.email' => 'Escribe una dirección de correo válida.',
            'smtp_puerto.integer' => 'El puerto es un número; con Gmail suele ser 587.',
        ];
    }
}
