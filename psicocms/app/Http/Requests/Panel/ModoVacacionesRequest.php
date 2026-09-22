<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;

class ModoVacacionesRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'activo' => ['required', 'boolean'],
            'hasta' => ['nullable', 'date_format:Y-m-d', 'after:today'],
        ];
    }

    public function messages(): array
    {
        return [
            'hasta.date_format' => 'La fecha de vuelta no tiene un formato válido.',
            'hasta.after' => 'La fecha de vuelta tiene que ser a partir de mañana.',
        ];
    }
}
