<?php

namespace App\Http\Requests\Panel;

use App\Services\TemaService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ActivarTemaRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'tema' => ['required', 'string', Rule::in(array_keys(app(TemaService::class)->disponibles()))],
            'modo' => ['required', Rule::in(['landing', 'multipagina'])],
        ];
    }

    public function messages(): array
    {
        return [
            'tema.in' => 'Ese tema no existe.',
            'modo.in' => 'Elige si quieres tu web en una sola página o en varias.',
        ];
    }
}
