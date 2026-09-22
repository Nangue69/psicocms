<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;

class MoverCitaRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'fecha' => ['required', 'date_format:Y-m-d'],
            'hora_inicio' => ['required', 'date_format:H:i'],
        ];
    }

    public function messages(): array
    {
        return [
            'fecha.required' => 'Falta el día al que quieres mover la cita.',
            'fecha.date_format' => 'La fecha no tiene un formato válido.',
            'hora_inicio.required' => 'Falta la hora a la que quieres mover la cita.',
            'hora_inicio.date_format' => 'La hora no tiene un formato válido.',
        ];
    }
}
