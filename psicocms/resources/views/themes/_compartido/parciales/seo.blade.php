@php
    $titulo = $ajustes['seo_titulo'] ?? '';
    $titulo = $titulo ?: trim($nombre.' · '.($ajustes['descripcion_corta'] ?? 'Psicología'));
    $descripcion = $ajustes['seo_descripcion'] ?? '';
    $descripcion = $descripcion ?: ($ajustes['eslogan'] ?? '');
    $indexar = ($ajustes['seo_robots'] ?? 'indexar') === 'indexar' && ! ($esVistaPrevia ?? false);
@endphp

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $titulo }}</title>
<meta name="description" content="{{ $descripcion }}">
<meta name="robots" content="{{ $indexar ? 'index, follow' : 'noindex, nofollow' }}">
<link rel="canonical" href="{{ url()->current() }}">

<meta property="og:type" content="website">
<meta property="og:title" content="{{ $titulo }}">
<meta property="og:description" content="{{ $descripcion }}">
<meta property="og:url" content="{{ url()->current() }}">
@if ($web->imagen('og_imagen'))
    <meta property="og:image" content="{{ url($web->imagen('og_imagen')) }}">
@endif
<meta name="twitter:card" content="summary_large_image">

@if (! empty($ajustes['seo_google_verificacion']))
    <meta name="google-site-verification" content="{{ $ajustes['seo_google_verificacion'] }}">
@endif

<link rel="stylesheet" href="{{ asset_v('css/fuentes.css') }}">
<link rel="stylesheet" href="{{ asset_v('vendor/fontawesome/css/all.min.css') }}">
<link rel="stylesheet" href="{{ asset_v('css/publico/base.css') }}">
<link rel="stylesheet" href="{{ asset_v('css/publico/secciones.css') }}">
<link rel="stylesheet" href="{{ $temas->urlCss($tema) }}">
