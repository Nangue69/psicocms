@extends('panel.layouts.app')

@section('titulo', 'Editar servicio')

@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/web.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset_v('js/panel/web.js') }}" defer></script>
@endpush

@section('contenido')
    <x-panel.cabecera-pagina titulo="Editar servicio" :subtitulo="$servicio->titulo">
        <x-slot:acciones>
            <x-panel.boton variante="fantasma" :href="route('panel.web.servicios')" icono="fa-solid fa-arrow-left">Volver</x-panel.boton>
            <form method="POST" action="{{ route('panel.web.servicios.eliminar', $servicio) }}"
                  data-confirmar="¿Seguro que quieres eliminar el servicio «{{ $servicio->titulo }}»?"
                  data-confirmar-titulo="Eliminar servicio" data-confirmar-boton="Sí, eliminar">
                @csrf
                @method('DELETE')
                <x-panel.boton tipo="submit" variante="texto" icono="fa-solid fa-trash-can">Eliminar</x-panel.boton>
            </form>
        </x-slot:acciones>
    </x-panel.cabecera-pagina>

    @include('panel.web.servicios._formulario', ['accion' => route('panel.web.servicios.actualizar', $servicio)])
@endsection
