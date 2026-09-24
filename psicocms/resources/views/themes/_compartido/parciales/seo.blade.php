@php
    $seo = $seo ?? [];
    $tituloBase = $ajustes['seo_titulo'] ?? '';
    $tituloBase = $tituloBase ?: trim($nombre.' · '.($ajustes['descripcion_corta'] ?? 'Psicología'));

    // Cada pagina antepone su nombre; la portada usa el titulo general tal cual
    $titulo = ! empty($seo['titulo']) ? $seo['titulo'].' · '.$nombre : $tituloBase;

    $descripcionBase = $ajustes['seo_descripcion'] ?? '';
    $descripcionBase = $descripcionBase ?: ($ajustes['eslogan'] ?? '');
    $descripcion = $seo['descripcion'] ?? null;
    $descripcion = $descripcion ?: $descripcionBase;

    $indexar = ($ajustes['seo_robots'] ?? 'indexar') === 'indexar' && ! ($esVistaPrevia ?? false);
    $canonica = $seo['canonica'] ?? url()->current();
    $imagenSocial = $web->imagen($seo['imagen'] ?? 'og_imagen');
    $tipo = $seo['tipo'] ?? 'website';
@endphp

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $titulo }}</title>
<meta name="description" content="{{ $descripcion }}">
<meta name="robots" content="{{ $indexar ? 'index, follow' : 'noindex, nofollow' }}">
<link rel="canonical" href="{{ $canonica }}">

<meta property="og:type" content="{{ $tipo }}">
<meta property="og:site_name" content="{{ $nombre }}">
<meta property="og:locale" content="es_ES">
<meta property="og:title" content="{{ $titulo }}">
<meta property="og:description" content="{{ $descripcion }}">
<meta property="og:url" content="{{ $canonica }}">
@if ($imagenSocial)
    <meta property="og:image" content="{{ url($imagenSocial) }}">
    <meta name="twitter:image" content="{{ url($imagenSocial) }}">
@endif
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $titulo }}">
<meta name="twitter:description" content="{{ $descripcion }}">

@if (! empty($ajustes['seo_google_verificacion']))
    <meta name="google-site-verification" content="{{ $ajustes['seo_google_verificacion'] }}">
@endif

@if ($web->imagen('logo'))
    <link rel="icon" href="{{ $web->imagen('logo') }}">
@endif

{{-- La tipografia principal se pide cuanto antes: es lo que mas tarda en verse --}}
<link rel="preload" as="font" type="font/woff2" href="{{ asset('fonts/lexend-400.woff2') }}" crossorigin>
<link rel="preload" as="style" href="{{ asset_v('css/publico/secciones.css') }}">

<link rel="stylesheet" href="{{ asset_v('css/fuentes.css') }}">
<link rel="stylesheet" href="{{ asset_v('vendor/fontawesome/css/all.min.css') }}">
<link rel="stylesheet" href="{{ asset_v('css/publico/base.css') }}">
<link rel="stylesheet" href="{{ asset_v('css/publico/secciones.css') }}">
@if (in_array('reservas', $secciones ?? [], true))
    <link rel="stylesheet" href="{{ asset_v('css/publico/reservas.css') }}">
@endif

@if (($pagina ?? null) === 'blog')
    <link rel="stylesheet" href="{{ asset_v('css/publico/blog.css') }}">
@endif

@if (! empty($especialidad))
    <link rel="stylesheet" href="{{ asset_v('css/publico/especialidad.css') }}">
@endif

<link rel="stylesheet" href="{{ $temas->urlCss($tema) }}">

@unless ($esVistaPrevia ?? false)
    @include('themes._compartido.parciales.datos-estructurados')
@endunless
