@extends('panel.layouts.app')

@section('titulo', 'Anotar sesión')

@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/historias.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset_v('js/panel/historias.js') }}" defer></script>
@endpush

@section('contenido')
    <x-panel.cabecera-pagina titulo="Anotar sesión" :subtitulo="'Historia clínica de '.$paciente->nombre_completo">
        <x-slot:acciones>
            <x-panel.boton variante="fantasma" :href="route('panel.pacientes.historia', $paciente)" icono="fa-solid fa-arrow-left">
                Volver a la historia
            </x-panel.boton>
        </x-slot:acciones>
    </x-panel.cabecera-pagina>

    @include('panel.historias._formulario', ['accion' => route('panel.historias.guardar', $paciente)])
@endsection
