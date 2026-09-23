<!DOCTYPE html>
<html lang="es">
<head>
    @include('themes._compartido.parciales.seo')
</head>
<body class="web web--multipagina" data-tema="{{ $tema }}">
    @includeWhen($esVistaPrevia ?? false, 'themes._compartido.parciales.aviso-vista-previa')

    <a class="web__saltar" href="#contenido">Saltar al contenido</a>

    @include('themes._compartido.parciales.cabecera')

    <main id="contenido">
        {{-- En modo multipagina cada seccion vive en su propia URL (FASE 16). Mientras tanto, la vista
             previa las muestra seguidas para que se vea el diseño completo del tema. --}}
        @foreach ($secciones as $seccion)
            @include($temas->vista($seccion, $tema), ['seccion' => $seccion])
        @endforeach
    </main>

    @include('themes._compartido.parciales.pie')
    @include('themes._compartido.parciales.boton-flotante')

    <script src="{{ asset_v('js/publico/web.js') }}" defer></script>
</body>
</html>
