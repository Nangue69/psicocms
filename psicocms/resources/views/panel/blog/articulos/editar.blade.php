@extends('panel.layouts.app')

@section('titulo', 'Editar artículo')

@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/blog.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset_v('js/panel/blog-articulo.js') }}" defer></script>
@endpush

@php $estado = \App\Models\Articulo::ESTADOS[$articulo->estado_visible]; @endphp

@section('contenido')
    <x-panel.cabecera-pagina titulo="Editar artículo" :subtitulo="$articulo->titulo">
        <x-slot:acciones>
            <x-panel.badge :tipo="$estado['badge']" :icono="$estado['icono']">{{ $estado['texto'] }}</x-panel.badge>
            <form method="POST" action="{{ route('panel.blog.articulos.eliminar', $articulo) }}"
                  data-confirmar="¿Seguro que quieres eliminar el artículo «{{ $articulo->titulo }}»? No se puede deshacer."
                  data-confirmar-titulo="Eliminar artículo" data-confirmar-boton="Sí, eliminar">
                @csrf
                @method('DELETE')
                <x-panel.boton tipo="submit" variante="texto" icono="fa-solid fa-trash-can">Eliminar</x-panel.boton>
            </form>
        </x-slot:acciones>
    </x-panel.cabecera-pagina>

    @include('panel.blog.articulos._formulario', ['accion' => route('panel.blog.articulos.actualizar', $articulo)])
@endsection
