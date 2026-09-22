<?php

namespace App\Models\Concerns;

use App\Support\Telefono;

/**
 * Un unico criterio de telefono para todo el sistema (login, alta manual y reservas publicas):
 * se guarda siempre en digitos, sin espacios ni prefijo.
 */
trait NormalizaTelefono
{
    public function setTelefonoAttribute(?string $valor): void
    {
        $this->attributes['telefono'] = Telefono::normalizar($valor);
    }
}
