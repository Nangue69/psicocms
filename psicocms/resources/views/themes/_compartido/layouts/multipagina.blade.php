<!DOCTYPE html>
<html lang="es" data-pagina="{{ $pagina ?? 'inicio' }}">
<head>
    @include('themes._compartido.parciales.seo')
</head>
<body class="web web--multipagina" data-tema="{{ $tema }}">
    @includeWhen($esVistaPrevia ?? false, 'themes._compartido.parciales.aviso-vista-previa')

    <a class="web__saltar" href="#contenido">Saltar al contenido</a>

    @include('themes._compartido.parciales.cabecera')

    <main id="contenido">
        {{-- Cada pagina trae solo sus secciones; la vista previa del panel las muestra todas seguidas --}}
        @includeWhen(! empty($seo['h1']), 'themes._compartido.parciales.portada-pagina')

        @hasSection('contenido')
            @yield('contenido')
        @else
            @foreach ($secciones as $seccion)
                @include($temas->vista($seccion, $tema), ['seccion' => $seccion])
            @endforeach
        @endif
    </main>

    @include('themes._compartido.parciales.pie')
    @include('themes._compartido.parciales.boton-flotante')

    <script src="{{ asset_v('js/publico/web.js') }}" defer></script>

    @if (in_array('reservas', $secciones ?? [], true))
        <script src="{{ asset_v('js/publico/reservas.js') }}" defer></script>
    @endif
</body>
</html>
