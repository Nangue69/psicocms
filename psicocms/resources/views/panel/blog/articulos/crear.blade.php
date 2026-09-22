@extends('panel.layouts.app')

@section('titulo', 'Nuevo artículo')

@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/blog.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset_v('js/panel/blog-articulo.js') }}" defer></script>
@endpush

@section('contenido')
    <x-panel.cabecera-pagina titulo="Nuevo artículo" subtitulo="Escríbelo con calma: puedes guardarlo como borrador y publicarlo cuando quieras." />

    @include('panel.blog.articulos._formulario', ['accion' => route('panel.blog.articulos.guardar')])
@endsection
