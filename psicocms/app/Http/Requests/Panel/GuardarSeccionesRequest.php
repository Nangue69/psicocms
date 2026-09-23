<?php

namespace App\Http\Requests\Panel;

use App\Support\SeccionesWeb;
use Illuminate\Foundation\Http\FormRequest;

class GuardarSeccionesRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'secciones' => ['nullable', 'array:'.implode(',', array_keys(SeccionesWeb::SECCIONES))],
            'secciones.*' => ['boolean'],
        ];
    }
}
