<?php

namespace App\Http\Requests\Panel;

use App\Support\RedesSociales;
use Illuminate\Foundation\Http\FormRequest;

class GuardarRedesRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $redes = collect((array) $this->input('redes', []))
            ->map(fn ($enlace) => trim((string) $enlace) ?: null)
            ->all();

        $this->merge(['redes' => $redes]);
    }

    public function rules(): array
    {
        return [
            'redes' => ['nullable', 'array:'.implode(',', RedesSociales::claves())],
            'redes.*' => ['nullable', 'url', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return ['redes.*.url' => 'Pega la dirección completa, empezando por https://'];
    }
}
