<?php

namespace App\Http\Requests\Instalacion;

use App\Services\TemaService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TemaRequest extends FormRequest
{
    public function rules(): array
    {
        $disponibles = array_keys(app(TemaService::class)->disponibles());

        return [
            'tema' => ['required', Rule::in($disponibles)],
            'modo' => ['required', Rule::in(['landing', 'multipagina'])],
        ];
    }

    public function messages(): array
    {
        return [
            'tema.required' => 'Elige uno de los temas.',
            'tema.in' => 'Ese tema no existe.',
            'modo.required' => 'Elige si quieres la web en una sola página o en varias.',
        ];
    }
}
