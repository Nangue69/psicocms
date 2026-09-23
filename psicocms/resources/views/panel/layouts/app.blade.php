<!DOCTYPE html>
@php
    $temaPanel = App\Support\AparienciaPanel::tema(auth()->user());
    $colorPanel = App\Support\AparienciaPanel::color(auth()->user());
@endphp
<html lang="es" data-tema="{{ $temaPanel }}" data-color="{{ $colorPanel }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo', 'Panel') · PsicoCMS</title>

    <script src="{{ asset_v('js/panel/preferencias-iniciales.js') }}"></script>
    {{-- Obligatorio en todas las paginas del panel: cierra la sesion no recordada al reabrir el navegador --}}
    @include('panel.parciales.sesion-navegador')

    <link rel="stylesheet" href="{{ asset_v('css/fuentes.css') }}">
    <link rel="stylesheet" href="{{ asset_v('vendor/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset_v('css/panel/variables.css') }}">
    <link rel="stylesheet" href="{{ asset_v('css/panel/base.css') }}">
    <link rel="stylesheet" href="{{ asset_v('css/panel/layout.css') }}">
    <link rel="stylesheet" href="{{ asset_v('css/panel/componentes.css') }}">
    <link rel="stylesheet" href="{{ asset_v('css/panel/formularios.css') }}">
    <link rel="stylesheet" href="{{ asset_v('css/panel/tablas.css') }}">
    <link rel="stylesheet" href="{{ asset_v('css/panel/modales.css') }}">
    <link rel="stylesheet" href="{{ asset_v('css/panel/apariencia.css') }}">
    @stack('estilos')

    <script src="{{ asset_v('js/panel/modales.js') }}" defer></script>
    <script src="{{ asset_v('js/panel/toasts.js') }}" defer></script>
    <script src="{{ asset_v('js/panel/confirmar.js') }}" defer></script>
    <script src="{{ asset_v('js/panel/sidebar.js') }}" defer></script>
    <script src="{{ asset_v('js/panel/interfaz.js') }}" defer></script>
    <script src="{{ asset_v('js/panel/subida-imagen.js') }}" defer></script>
    <script src="{{ asset_v('js/panel/apariencia.js') }}" defer></script>
    @stack('scripts')
</head>
<body class="panel">
    <a class="panel__saltar" href="#contenido">Saltar al contenido</a>

    @include('panel.parciales.menu-lateral')

    <div class="panel__velo" data-cerrar-menu aria-hidden="true"></div>

    <div class="panel__principal">
        @include('panel.parciales.barra-superior')

        <main class="panel__contenido" id="contenido" tabindex="-1">
            @include('panel.parciales.avisos-globales')
            @yield('contenido')
        </main>
    </div>

    <x-panel.toast />
    <x-panel.confirmar-borrado />
    @include('panel.parciales.modal-apariencia')
    @stack('modales')
</body>
</html>
