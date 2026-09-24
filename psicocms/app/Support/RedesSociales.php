<?php

namespace App\Support;

/**
 * Las redes que pueden aparecer en la web. La clave es la de `ajustes`; el pie solo
 * pinta las que tengan enlace, asi que no hace falta un interruptor por red.
 */
class RedesSociales
{
    public const REDES = [
        'red_instagram' => [
            'nombre' => 'Instagram',
            'icono' => 'fa-brands fa-instagram',
            'ejemplo' => 'https://instagram.com/tu_usuario',
        ],
        'red_facebook' => [
            'nombre' => 'Facebook',
            'icono' => 'fa-brands fa-facebook-f',
            'ejemplo' => 'https://facebook.com/tu_pagina',
        ],
        'red_twitter' => [
            'nombre' => 'X (antes Twitter)',
            'icono' => 'fa-brands fa-x-twitter',
            'ejemplo' => 'https://x.com/tu_usuario',
        ],
        'red_linkedin' => [
            'nombre' => 'LinkedIn',
            'icono' => 'fa-brands fa-linkedin-in',
            'ejemplo' => 'https://linkedin.com/in/tu-perfil',
        ],
        'red_tiktok' => [
            'nombre' => 'TikTok',
            'icono' => 'fa-brands fa-tiktok',
            'ejemplo' => 'https://tiktok.com/@tu_usuario',
        ],
        'red_youtube' => [
            'nombre' => 'YouTube',
            'icono' => 'fa-brands fa-youtube',
            'ejemplo' => 'https://youtube.com/@tu_canal',
        ],
    ];

    public static function claves(): array
    {
        return array_keys(self::REDES);
    }
}
