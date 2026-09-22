<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo', 'Instalación') · PsicoCMS</title>
    <link rel="stylesheet" href="{{ asset_v('css/fuentes.css') }}">
    <link rel="stylesheet" href="{{ asset_v('vendor/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset_v('css/instalacion.css') }}">
</head>
<body>
<div class="instalador">
    <aside class="instalador__lateral">
        <div class="instalador__marca">
            <span class="instalador__logo"><i class="fa-solid fa-seedling"></i></span>
            <span>
                <span class="instalador__nombre">PsicoCMS</span>
                <span class="instalador__lema">Asistente de instalación</span>
            </span>
        </div>

        <ol class="pasos">
            @foreach ($listaPasos as $numero => $info)
                <li class="pasos__item
                    {{ $numero === $paso ? 'pasos__item--actual' : '' }}
                    {{ $numero < $paso ? 'pasos__item--hecho' : '' }}">
                    <span class="pasos__numero">
                        @if ($numero < $paso)
                            <i class="fa-solid fa-check"></i>
                        @else
                            {{ $numero }}
                        @endif
                    </span>
                    <span class="pasos__texto">
                        {{ $info['titulo'] }}
                        <span class="pasos__detalle">{{ $info['detalle'] }}</span>
                    </span>
                </li>
            @endforeach
        </ol>
    </aside>

    <main class="instalador__contenido">
        <div class="instalador__panel">
            <div class="progreso">
                <p class="progreso__texto">
                    <span>Paso {{ $paso }} de {{ $totalPasos }}</span>
                    <span>{{ round($paso / $totalPasos * 100) }}%</span>
                </p>
                <div class="progreso__barra" role="progressbar"
                     aria-valuenow="{{ $paso }}" aria-valuemin="1" aria-valuemax="{{ $totalPasos }}">
                    <div class="progreso__relleno" style="width: {{ $paso / $totalPasos * 100 }}%"></div>
                </div>
            </div>

            @yield('contenido')
        </div>
    </main>
</div>

@stack('scripts')
</body>
</html>
