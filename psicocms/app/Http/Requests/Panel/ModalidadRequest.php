<?php

namespace App\Http\Requests\Panel;

use App\Services\DisponibilidadService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ModalidadRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'modalidad' => ['required', Rule::in(array_keys(DisponibilidadService::MODALIDADES))],
        ];
    }
}
