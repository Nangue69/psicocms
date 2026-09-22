<?php

namespace App\Http\Requests\Instalacion;

use App\Support\Telefono;
use Illuminate\Foundation\Http\FormRequest;

class InformacionPublicaRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'telefono_citas' => Telefono::normalizar($this->input('telefono_citas')),
            'whatsapp' => Telefono::normalizar($this->input('whatsapp')),
        ]);
    }

    public function rules(): array
    {
        return [
            'eslogan' => ['required', 'string', 'max:190'],
            'palabra_destacada' => ['nullable', 'string', 'max:60'],
            'numero_colegiado' => ['nullable', 'string', 'max:60'],
            'telefono_citas' => ['required', 'digits_between:9,15'],
            'whatsapp' => ['nullable', 'digits_between:9,15'],
            'email_citas' => ['required', 'email:rfc', 'max:190'],
            'sobre_mi' => ['nullable', 'string', 'max:6000'],
            'direccion' => ['nullable', 'string', 'max:190'],
            'ciudad' => ['nullable', 'string', 'max:120'],
            'horario_atencion' => ['nullable', 'string', 'max:190'],

            'servicios' => ['array', 'max:12'],
            'servicios.*.titulo' => ['nullable', 'string', 'max:120'],
            'servicios.*.descripcion' => ['nullable', 'string', 'max:500'],
            'servicios.*.icono' => ['nullable', 'string', 'max:60'],

            'especialidades' => ['array', 'max:30'],
            'especialidades.*' => ['nullable', 'string', 'max:120'],

            'planes' => ['array'],
            'planes.*.nombre' => ['nullable', 'string', 'max:120'],
            'planes.*.precio' => ['nullable', 'numeric', 'min:0', 'max:99999'],
            'planes.*.periodo' => ['nullable', 'string', 'max:40'],
        ];
    }

    public function messages(): array
    {
        return [
            'eslogan.required' => 'Escribe una frase gancho para tu web.',
            'telefono_citas.required' => 'Indica el teléfono al que te pedirán cita.',
            'telefono_citas.digits_between' => 'El teléfono de citas debe tener solo números.',
            'whatsapp.digits_between' => 'El WhatsApp debe tener solo números.',
            'email_citas.required' => 'Indica el email para las citas.',
            'email_citas.email' => 'Ese email no tiene un formato válido.',
        ];
    }

    public function attributes(): array
    {
        return [
            'eslogan' => 'frase gancho',
            'telefono_citas' => 'teléfono para citas',
            'email_citas' => 'email para citas',
            'numero_colegiado' => 'número de colegiado',
            'sobre_mi' => 'sobre mí',
            'horario_atencion' => 'horario',
        ];
    }
}
