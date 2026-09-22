@extends('panel.layouts.app')

@section('titulo', 'Editar anotación')

@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/historias.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset_v('js/panel/historias.js') }}" defer></script>
@endpush

@section('contenido')
    <x-panel.cabecera-pagina titulo="Editar anotación"
        :subtitulo="$paciente->nombre_completo.' · '.$sesion->fecha->translatedFormat('j \d\e F \d\e Y')">
        <x-slot:acciones>
            <x-panel.boton variante="fantasma" :href="route('panel.pacientes.historia', $paciente)" icono="fa-solid fa-arrow-left">
                Volver a la historia
            </x-panel.boton>
        </x-slot:acciones>
    </x-panel.cabecera-pagina>

    @include('panel.historias._formulario', ['accion' => route('panel.historias.actualizar', $sesion)])
@endsection
