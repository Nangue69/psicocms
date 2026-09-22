<?php

use App\Services\AjustesService;

if (! function_exists('asset_v')) {
    function asset_v(string $ruta): string
    {
        $absoluta = public_path($ruta);
        $version = is_file($absoluta) ? filemtime($absoluta) : null;

        return asset($ruta).($version ? '?v='.$version : '');
    }
}

if (! function_exists('ajuste')) {
    function ajuste(string $clave, mixed $porDefecto = null): mixed
    {
        return app(AjustesService::class)->obtener($clave, $porDefecto);
    }
}

if (! function_exists('ajuste_activo')) {
    function ajuste_activo(string $clave, bool $porDefecto = false): bool
    {
        return app(AjustesService::class)->booleano($clave, $porDefecto);
    }
}
