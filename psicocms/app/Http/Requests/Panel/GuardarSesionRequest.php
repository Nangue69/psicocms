<?php

namespace App\Http\Requests\Panel;

use App\Support\HtmlSeguro;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GuardarSesionRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'titulo' => trim((string) $this->input('titulo')) ?: null,
            'contenido' => HtmlSeguro::limpiar($this->input('contenido')) ?: null,
            'cita_id' => $this->input('cita_id') ?: null,
        ]);
    }

    public function rules(): array
    {
        $paciente = $this->route('paciente') ?? $this->route('sesion')?->paciente;

        return [
            'fecha' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'titulo' => ['nullable', 'string', 'max:190'],
            'contenido' => ['nullable', 'string', 'max:500000'],
            // La cita vinculada tiene que ser de este mismo paciente.
            'cita_id' => ['nullable', 'integer', Rule::exists('citas', 'id')->where('paciente_id', $paciente?->id)],
            'adjuntos' => ['nullable', 'array', 'max:10'],
            'adjuntos.*' => ['file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:10240'],
        ];
    }

    public function after(): array
    {
        return [
            function ($validador) {
                if (! $this->filled('contenido') && ! $this->hasFile('adjuntos') && ! $this->boolean('tiene_adjuntos')) {
                    $validador->errors()->add('contenido', 'Escribe algo sobre la sesión o adjunta al menos un archivo.');
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'fecha.required' => 'Elige el día de la sesión.',
            'fecha.date_format' => 'La fecha no es válida.',
            'fecha.before_or_equal' => 'La fecha de la sesión no puede ser futura.',
            'titulo.max' => 'El título puede tener como mucho 190 caracteres.',
            'cita_id.exists' => 'Esa cita no es de este paciente.',
            'adjuntos.max' => 'Puedes subir como mucho 10 archivos a la vez.',
            'adjuntos.*.mimes' => 'Los archivos deben ser imágenes (JPG, PNG o WEBP) o PDF.',
            'adjuntos.*.max' => 'Cada archivo puede pesar como mucho 10 MB.',
        ];
    }
}
