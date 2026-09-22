<?php

namespace App\Http\Requests\Panel;

use App\Models\Paciente;
use App\Support\Telefono;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GuardarPacienteRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'nombre' => trim((string) $this->input('nombre')),
            'apellidos' => trim((string) $this->input('apellidos')) ?: null,
            'telefono' => Telefono::normalizar($this->input('telefono')),
            'email' => trim((string) $this->input('email')) ?: null,
            'dni' => mb_strtoupper(trim((string) $this->input('dni'))) ?: null,
            'direccion' => trim((string) $this->input('direccion')) ?: null,
            'ciudad' => trim((string) $this->input('ciudad')) ?: null,
            'motivo_principal' => trim((string) $this->input('motivo_principal')) ?: null,
            'notas' => trim((string) $this->input('notas')) ?: null,
        ]);
    }

    public function rules(): array
    {
        $paciente = $this->route('paciente');

        return [
            'nombre' => ['required', 'string', 'max:120'],
            'apellidos' => ['nullable', 'string', 'max:160'],
            // Al crear, el duplicado lo resuelve el controlador ofreciendo ir a su ficha (o recuperarla).
            'telefono' => array_filter([
                'required',
                'digits_between:9,15',
                $paciente ? Rule::unique('pacientes', 'telefono')->ignore($paciente->id) : null,
            ]),
            'email' => ['nullable', 'email:rfc', 'max:190'],
            'fecha_nacimiento' => ['nullable', 'date_format:Y-m-d', 'before:today', 'after:1900-01-01'],
            'genero' => ['required', Rule::in(array_keys(Paciente::GENEROS))],
            'dni' => ['nullable', 'string', 'max:20'],
            'direccion' => ['nullable', 'string', 'max:190'],
            'ciudad' => ['nullable', 'string', 'max:120'],
            'estado' => ['required', Rule::in(array_keys(Paciente::ESTADOS))],
            'motivo_principal' => ['nullable', 'string', 'max:2000'],
            'notas' => ['nullable', 'string', 'max:20000'],
            'consentimiento_datos' => ['nullable', 'boolean'],
            'fecha_consentimiento' => ['nullable', 'date_format:Y-m-d', 'before_or_equal:today'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'Escribe el nombre del paciente.',
            'telefono.required' => 'El teléfono es obligatorio: es lo que identifica a cada paciente.',
            'telefono.digits_between' => 'El teléfono debe tener solo números (entre 9 y 15).',
            'telefono.unique' => 'Ya tienes un paciente con ese teléfono.',
            'email.email' => 'Ese correo no parece válido.',
            'fecha_nacimiento.before' => 'La fecha de nacimiento tiene que ser anterior a hoy.',
            'fecha_nacimiento.date_format' => 'La fecha de nacimiento no es válida.',
            'genero.required' => 'Elige una opción de género (puedes dejar «Prefiere no decirlo»).',
            'estado.required' => 'Elige el estado del paciente.',
            'fecha_consentimiento.before_or_equal' => 'La fecha del consentimiento no puede ser futura.',
        ];
    }
}
