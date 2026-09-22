<?php

namespace App\Http\Requests\Instalacion;

use Illuminate\Foundation\Http\FormRequest;

class BaseDatosRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'db_host' => ['required', 'string', 'max:190'],
            'db_port' => ['required', 'integer', 'between:1,65535'],
            'db_database' => ['required', 'string', 'max:64', 'regex:/^[A-Za-z0-9_]+$/'],
            'db_username' => ['required', 'string', 'max:190'],
            'db_password' => ['nullable', 'string', 'max:190'],
            'vaciar_bd' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'db_host.required' => 'Indica la dirección del servidor de base de datos.',
            'db_port.required' => 'Indica el puerto del servidor.',
            'db_port.integer' => 'El puerto tiene que ser un número.',
            'db_database.required' => 'Indica el nombre de la base de datos.',
            'db_database.regex' => 'El nombre de la base de datos solo puede tener letras, números y guiones bajos.',
            'db_username.required' => 'Indica el usuario de la base de datos.',
        ];
    }

    public function attributes(): array
    {
        return [
            'db_host' => 'servidor',
            'db_port' => 'puerto',
            'db_database' => 'base de datos',
            'db_username' => 'usuario',
            'db_password' => 'contraseña',
        ];
    }
}
