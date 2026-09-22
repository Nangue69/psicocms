<?php

namespace App\Support;

class Telefono
{
    public static function normalizar(?string $valor): string
    {
        $soloDigitos = preg_replace('/\D/', '', (string) $valor);

        if (str_starts_with($soloDigitos, '0034')) {
            $soloDigitos = substr($soloDigitos, 4);
        } elseif (strlen($soloDigitos) === 11 && str_starts_with($soloDigitos, '34')) {
            $soloDigitos = substr($soloDigitos, 2);
        }

        return $soloDigitos;
    }

    public static function paraEnlace(?string $valor): string
    {
        $normalizado = static::normalizar($valor);

        return strlen($normalizado) === 9 ? '+34'.$normalizado : '+'.$normalizado;
    }

    public static function paraWhatsapp(?string $valor): string
    {
        $normalizado = static::normalizar($valor);

        return strlen($normalizado) === 9 ? '34'.$normalizado : $normalizado;
    }

    public static function formatear(?string $valor): string
    {
        $normalizado = static::normalizar($valor);

        if (strlen($normalizado) !== 9) {
            return $normalizado;
        }

        return substr($normalizado, 0, 3).' '.substr($normalizado, 3, 3).' '.substr($normalizado, 6, 3);
    }
}
