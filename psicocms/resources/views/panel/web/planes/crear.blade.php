@extends('panel.layouts.app')

@section('titulo', 'Nuevo plan')

@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/web.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset_v('js/panel/web.js') }}" defer></script>
@endpush

@section('contenido')
    <x-panel.cabecera-pagina titulo="Nuevo plan" subtitulo="Aparecerá en la sección «Planes y precios» de tu web.">
        <x-slot:acciones>
            <x-panel.boton variante="fantasma" :href="route('panel.web.planes')" icono="fa-solid fa-arrow-left">Volver</x-panel.boton>
        </x-slot:acciones>
    </x-panel.cabecera-pagina>

    @include('panel.web.planes._formulario', ['accion' => route('panel.web.planes.guardar')])
@endsection
