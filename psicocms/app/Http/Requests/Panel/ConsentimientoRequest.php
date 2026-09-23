<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;

class ConsentimientoRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'consentimiento_datos' => ['nullable', 'boolean'],
            'fecha_consentimiento' => ['nullable', 'date_format:Y-m-d', 'before_or_equal:today'],
        ];
    }

    public function messages(): array
    {
        return [
            'fecha_consentimiento.date_format' => 'La fecha de la firma no es válida.',
            'fecha_consentimiento.before_or_equal' => 'La fecha de la firma no puede ser futura.',
        ];
    }
}
