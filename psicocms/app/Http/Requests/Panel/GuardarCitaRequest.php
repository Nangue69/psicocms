<?php

namespace App\Http\Requests\Panel;

use App\Models\Cita;
use App\Rules\HuecoDisponible;
use App\Services\CitaService;
use App\Services\DisponibilidadService;
use App\Support\Telefono;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GuardarCitaRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'nombre' => trim((string) $this->input('nombre')),
            'apellidos' => trim((string) $this->input('apellidos')) ?: null,
            'telefono' => Telefono::normalizar($this->input('telefono')),
            'email' => trim((string) $this->input('email')) ?: null,
            'hora_inicio' => $this->filled('hora_inicio') ? substr((string) $this->input('hora_inicio'), 0, 5) : null,
        ]);
    }

    public function rules(): array
    {
        /** @var Cita|null $cita */
        $cita = $this->route('cita');
        $reglasHora = ['required', 'date_format:H:i'];

        // Si se edita una cita sin moverla (p. ej. para cambiar notas o estado), no se revalida el hueco:
        // una cita ya pasada debe poder editarse aunque su fecha no sea reservable hoy.
        if (app(CitaService::class)->cambiaHueco($this->all(), $cita)) {
            $reglasHora[] = new HuecoDisponible($this->input('fecha'), $this->input('modalidad'), $cita?->id);
        }

        return [
            'nombre' => ['required', 'string', 'max:120'],
            'apellidos' => ['nullable', 'string', 'max:160'],
            'telefono' => ['required', 'digits_between:9,15'],
            'email' => ['nullable', 'email:rfc', 'max:190'],
            'paciente_id' => ['nullable', 'integer', 'exists:pacientes,id'],
            'motivo' => ['nullable', 'string', 'max:2000'],
            'modalidad' => ['required', Rule::in(array_keys(DisponibilidadService::MODALIDADES))],
            'fecha' => ['required', 'date_format:Y-m-d'],
            'hora_inicio' => $reglasHora,
            'estado' => ['required', Rule::in(array_keys(Cita::ESTADOS))],
            'notas_internas' => ['nullable', 'string', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'Escribe el nombre del paciente.',
            'telefono.required' => 'El teléfono es obligatorio: sirve para identificar al paciente.',
            'telefono.digits_between' => 'El teléfono debe tener solo números (entre 9 y 15).',
            'email.email' => 'Ese correo no parece válido.',
            'modalidad.required' => 'Elige si la cita es online o presencial.',
            'fecha.required' => 'Elige el día de la cita.',
            'fecha.date_format' => 'La fecha no tiene un formato válido.',
            'hora_inicio.required' => 'Elige uno de los huecos disponibles.',
            'hora_inicio.date_format' => 'La hora no tiene un formato válido.',
            'estado.required' => 'Elige el estado de la cita.',
        ];
    }
}
