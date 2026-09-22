@extends('panel.layouts.app')

@section('titulo', 'Editar paciente')

@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/pacientes.css') }}">
@endpush

@section('contenido')
    <x-panel.cabecera-pagina titulo="Editar paciente" :subtitulo="$paciente->nombre_completo">
        <x-slot:acciones>
            <x-panel.boton variante="fantasma" :href="route('panel.pacientes.ver', $paciente)" icono="fa-solid fa-arrow-left">
                Volver a la ficha
            </x-panel.boton>
        </x-slot:acciones>
    </x-panel.cabecera-pagina>

    @include('panel.pacientes._formulario', [
        'accion' => route('panel.pacientes.actualizar', $paciente),
        'cancelar' => route('panel.pacientes.ver', $paciente),
    ])
@endsection
