<?php

namespace App\Http\Requests\Panel;

use App\Models\Cita;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CambiarEstadoCitaRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'estado' => ['required', Rule::in(array_keys(Cita::ESTADOS))],
        ];
    }

    public function messages(): array
    {
        return ['estado.in' => 'Ese estado no existe.'];
    }
}
