<?php

namespace App\Http\Requests\Panel;

use App\Services\DisponibilidadService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ConsultarHuecosRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'fecha' => ['required', 'date_format:Y-m-d'],
            'modalidad' => ['required', Rule::in(array_keys(DisponibilidadService::MODALIDADES))],
            'cita_id' => ['nullable', 'integer', 'exists:citas,id'],
        ];
    }
}
