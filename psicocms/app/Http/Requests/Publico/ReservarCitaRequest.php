<?php

namespace App\Http\Requests\Publico;

use App\Support\Telefono;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReservarCitaRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'nombre' => trim((string) $this->input('nombre')),
            'telefono' => Telefono::normalizar((string) $this->input('telefono')),
            'motivo' => trim((string) $this->input('motivo')) ?: null,
        ]);
    }

    public function rules(): array
    {
        return [
            'modalidad' => ['required', Rule::in(['online', 'presencial'])],
            'fecha' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'hora' => ['required', 'date_format:H:i'],
            'nombre' => ['required', 'string', 'min:2', 'max:120'],
            'telefono' => ['required', 'string', 'min:9', 'max:20'],
            'motivo' => ['nullable', 'string', 'max:500'],
            'privacidad' => ['accepted'],
            // Campo señuelo: los formularios automaticos lo rellenan, las personas no lo ven
            'apellido_segundo' => ['prohibited'],
        ];
    }

    public function messages(): array
    {
        return [
            'modalidad.required' => 'Elige si prefieres la sesión online o en consulta.',
            'fecha.required' => 'Elige el día de tu cita.',
            'fecha.after_or_equal' => 'Esa fecha ya ha pasado. Elige otro día.',
            'hora.required' => 'Elige la hora de tu cita.',
            'nombre.required' => 'Dime tu nombre para poder atenderte.',
            'nombre.min' => 'Escribe tu nombre completo.',
            'telefono.required' => 'Necesito un teléfono para confirmarte la cita.',
            'telefono.min' => 'Ese teléfono parece incompleto.',
            'motivo.max' => 'Cuéntamelo más breve, por favor (máximo 500 caracteres).',
            'privacidad.accepted' => 'Necesito que aceptes el tratamiento de tus datos para poder darte cita.',
            'apellido_segundo.prohibited' => 'No hemos podido procesar el formulario.',
        ];
    }
}
