<?php

namespace App\Http\Requests\Panel;

use App\Support\AparienciaPanel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GuardarAparienciaRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'tema' => ['required', Rule::in(array_keys(AparienciaPanel::TEMAS))],
            'color' => ['required', Rule::in(array_keys(AparienciaPanel::COLORES))],
        ];
    }
}
