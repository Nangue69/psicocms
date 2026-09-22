<?php

namespace App\Http\Requests\Auth;

use App\Models\Psicologa;
use App\Support\Telefono;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AccesoRequest extends FormRequest
{
    public const INTENTOS_MAXIMOS = 5;

    private const SEGUNDOS_BLOQUEO = 60;

    // Hash de una cadena aleatoria. Se compara contra el cuando el email no existe,
    // para que la respuesta tarde lo mismo y no delate que emails estan registrados.
    private const HASH_SENUELO = '$2y$12$sOEeQvOCLHFNJTBaUvv6YOB94ykPQBJ77vOXiCogNPAPysmHK0NOW';

    protected function prepareForValidation(): void
    {
        $this->comprobarBloqueo();

        $this->merge([
            'email' => Str::lower(trim((string) $this->input('email'))),
            'telefono' => Telefono::normalizar($this->input('telefono')),
        ]);
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'max:190'],
            'telefono' => ['required', 'digits_between:9,15'],
            'password' => ['required', 'string', 'max:190'],
            'recordarme' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Escribe tu email.',
            'email.email' => 'Ese email no tiene un formato válido.',
            'telefono.required' => 'Escribe tu teléfono.',
            'telefono.digits_between' => 'El teléfono debe tener solo números (entre 9 y 15).',
            'password.required' => 'Escribe tu contraseña.',
        ];
    }

    /**
     * Un formulario mal rellenado tambien es un intento fallido: cuenta para el limite.
     */
    protected function failedValidation(Validator $validator): void
    {
        $this->registrarFallo();

        $validator->errors()->add('acceso', $this->mensajeFallo('Revisa los campos marcados en rojo.'));

        parent::failedValidation($validator);
    }

    public function autenticar(): Psicologa
    {
        $psicologa = Psicologa::query()->where('email', $this->input('email'))->first();

        $passwordCorrecta = Hash::check(
            (string) $this->input('password'),
            $psicologa?->password ?? self::HASH_SENUELO
        );

        $telefonoCorrecto = $psicologa !== null
            && hash_equals((string) $psicologa->telefono, (string) $this->input('telefono'));

        if (! $psicologa || ! $telefonoCorrecto || ! $passwordCorrecta) {
            $this->registrarFallo();

            throw ValidationException::withMessages([
                'acceso' => $this->mensajeFallo(
                    'Los datos introducidos no son correctos. Revisa el email, el teléfono y la contraseña.'
                ),
            ]);
        }

        RateLimiter::clear($this->claveLimite());
        RateLimiter::clear($this->claveBloqueo());

        return $psicologa;
    }

    private function comprobarBloqueo(): void
    {
        if (! RateLimiter::tooManyAttempts($this->claveBloqueo(), 1)) {
            return;
        }

        $segundos = RateLimiter::availableIn($this->claveBloqueo());

        session()->flash('bloqueo_segundos', $segundos);

        throw ValidationException::withMessages([
            'acceso' => "Has hecho demasiados intentos. Por seguridad, espera {$segundos} segundos antes de volver a probar.",
        ]);
    }

    /**
     * Al llegar al maximo se abre un bloqueo aparte de 60 segundos completos desde ese momento
     * (el contador de intentos mide su minuto desde el primer fallo, no desde el ultimo).
     */
    private function registrarFallo(): void
    {
        RateLimiter::hit($this->claveLimite(), self::SEGUNDOS_BLOQUEO);

        if (RateLimiter::attempts($this->claveLimite()) >= self::INTENTOS_MAXIMOS) {
            RateLimiter::clear($this->claveLimite());
            RateLimiter::hit($this->claveBloqueo(), self::SEGUNDOS_BLOQUEO);
            session()->flash('bloqueo_segundos', RateLimiter::availableIn($this->claveBloqueo()));
        }
    }

    private function mensajeFallo(string $motivo): string
    {
        if (RateLimiter::tooManyAttempts($this->claveBloqueo(), 1)) {
            $segundos = RateLimiter::availableIn($this->claveBloqueo());

            return 'Has fallado '.self::INTENTOS_MAXIMOS.' veces seguidas. '
                ."Por seguridad, espera {$segundos} segundos antes de volver a probar.";
        }

        $restantes = RateLimiter::remaining($this->claveLimite(), self::INTENTOS_MAXIMOS);

        return $motivo.($restantes === 1 ? ' Te queda 1 intento.' : " Te quedan {$restantes} intentos.");
    }

    /**
     * Solo hay una cuenta: el limite va por dispositivo (IP) y no por email,
     * para que cambiar el email en cada intento no reinicie el contador.
     */
    private function claveLimite(): string
    {
        return 'acceso|'.$this->ip();
    }

    private function claveBloqueo(): string
    {
        return 'acceso-bloqueo|'.$this->ip();
    }
}
