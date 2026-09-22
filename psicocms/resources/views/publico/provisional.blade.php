<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ ajuste('psicologa_nombre_publico') ?: 'PsicoCMS' }}</title>
    <meta name="description" content="{{ ajuste('eslogan') }}">
    <link rel="stylesheet" href="{{ asset_v('css/fuentes.css') }}">
    <link rel="stylesheet" href="{{ asset_v('vendor/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset_v('css/instalacion.css') }}">
</head>
<body>
<main class="instalador__contenido" style="align-items: center;">
    <div class="instalador__panel" style="max-width: 62rem;">
        <div class="tarjeta">
            <h1 class="cabecera__titulo" style="font-size: 2.4rem;">
                {{ ajuste('psicologa_nombre_publico') ?: 'Tu web' }}
            </h1>
            <p class="cabecera__descripcion">{{ ajuste('eslogan') }}</p>

            <div class="aviso aviso--info" style="margin-top: 2rem;">
                <i class="fa-solid fa-screwdriver-wrench aviso__icono"></i>
                <div>
                    La web pública con el tema <strong>{{ ajuste('tema_activo', 'serenidad') }}</strong>
                    en modo <strong>{{ ajuste('tema_modo', 'landing') }}</strong>
                    se construye en las FASES 16 a 18.
                </div>
            </div>
        </div>
    </div>
</main>
</body>
</html>
