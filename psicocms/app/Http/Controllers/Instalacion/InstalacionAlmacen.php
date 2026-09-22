<?php

namespace App\Http\Controllers\Instalacion;

use App\Services\InstalacionService;

/**
 * Guarda en sesion lo que se va rellenando en el asistente, para que el boton
 * "Atras" no pierda datos y para no escribir nada en base de datos hasta el final.
 */
class InstalacionAlmacen
{
    private const CLAVE = InstalacionService::CLAVE_SESION;

    public function todo(): array
    {
        return session(self::CLAVE, []);
    }

    public function paso(int $paso): array
    {
        return $this->todo()["paso{$paso}"] ?? [];
    }

    public function guardarPaso(int $paso, array $datos): void
    {
        $todo = $this->todo();
        $todo["paso{$paso}"] = $datos;
        $todo['completados'] = array_values(array_unique([...($todo['completados'] ?? []), $paso]));

        session([self::CLAVE => $todo]);
    }

    public function pasoMaximoAlcanzado(): int
    {
        $completados = $this->todo()['completados'] ?? [];

        return $completados ? min(max($completados) + 1, 5) : 1;
    }

    public function limpiar(): void
    {
        session()->forget(self::CLAVE);
    }
}
