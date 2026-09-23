<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Orden nuevo de una lista ordenable del panel (servicios, especialidades, planes...).
 */
class OrdenarRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'orden' => ['required', 'array', 'max:200'],
            'orden.*' => ['required', 'integer', 'distinct'],
        ];
    }
}
