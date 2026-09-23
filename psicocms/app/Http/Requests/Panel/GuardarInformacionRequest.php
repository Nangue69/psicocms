<?php

namespace App\Http\Requests\Panel;

use App\Support\Telefono;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GuardarInformacionRequest extends FormRequest
{
    public function prepareForValidation(): void
    {
        foreach (['telefono_citas', 'whatsapp'] as $clave) {
            if ($this->has($clave)) {
                $this->merge([$clave => Telefono::normalizar($this->input($clave))]);
            }
        }
    }

    public function rules(): array
    {
        return match ($this->route('pestana')) {
            'identidad' => [
                'psicologa_nombre_publico' => ['required', 'string', 'max:120'],
                'eslogan' => ['required', 'string', 'max:190'],
                'palabra_destacada' => ['nullable', 'string', 'max:60'],
                'numero_colegiado' => ['nullable', 'string', 'max:40'],
                'descripcion_corta' => ['nullable', 'string', 'max:190'],
                'foto' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            ],
            'contacto' => [
                'telefono_citas' => ['nullable', 'digits_between:9,15'],
                'whatsapp' => ['nullable', 'digits_between:9,15'],
                'email_citas' => ['nullable', 'email:rfc', 'max:190'],
                'direccion' => ['nullable', 'string', 'max:190'],
                'ciudad' => ['nullable', 'string', 'max:120'],
                'codigo_postal' => ['nullable', 'string', 'max:10'],
                'mapa_url' => ['nullable', 'url', 'max:2000'],
                'horario_atencion' => ['nullable', 'string', 'max:190'],
            ],
            'sobre-mi' => [
                'sobre_mi' => ['nullable', 'string', 'max:200000'],
                'formacion' => ['nullable', 'string', 'max:200000'],
                'enfoque_terapeutico' => ['nullable', 'string', 'max:200000'],
                'anios_experiencia' => ['nullable', 'integer', 'min:0', 'max:80'],
            ],
            default => [
                'seo_titulo' => ['nullable', 'string', 'max:70'],
                'seo_descripcion' => ['nullable', 'string', 'max:170'],
                'seo_google_verificacion' => ['nullable', 'string', 'max:190'],
                'seo_robots' => ['nullable', Rule::in(['indexar', 'no_indexar'])],
            ],
        };
    }

    public function messages(): array
    {
        return [
            'psicologa_nombre_publico.required' => 'Escribe el nombre con el que quieres aparecer en tu web.',
            'eslogan.required' => 'Escribe la frase que recibe a quien entra en tu web.',
            'telefono_citas.digits_between' => 'El teléfono debe tener solo números (entre 9 y 15).',
            'whatsapp.digits_between' => 'El WhatsApp debe tener solo números (entre 9 y 15).',
            'email_citas.email' => 'Ese correo no parece válido.',
            'mapa_url.url' => 'La dirección del mapa tiene que ser un enlace completo (empieza por https://).',
            'anios_experiencia.integer' => 'Los años de experiencia se escriben con números.',
            'seo_titulo.max' => 'El título para Google puede tener como mucho 70 caracteres.',
            'seo_descripcion.max' => 'La descripción para Google puede tener como mucho 170 caracteres.',
            'foto.mimes' => 'La foto debe ser JPG, PNG o WEBP.',
            'foto.max' => 'La foto puede pesar como mucho 4 MB.',
        ];
    }

}
