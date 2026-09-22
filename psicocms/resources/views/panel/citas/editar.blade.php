@extends('panel.layouts.app')

@section('titulo', 'Editar cita')

@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/citas.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset_v('js/panel/citas-formulario.js') }}" defer></script>
@endpush

@php
    $desdeCalendario = old('volver', request('volver')) === 'calendario';
    $regreso = $desdeCalendario
        ? route('panel.citas.calendario', ['fecha' => $cita->fecha->toDateString()])
        : route('panel.citas.ver', $cita);
@endphp

@section('contenido')
    <x-panel.cabecera-pagina titulo="Editar cita" :subtitulo="$cita->descripcion">
        <x-slot:acciones>
            <x-panel.boton variante="fantasma" :href="$regreso" icono="fa-solid fa-arrow-left">
                {{ $desdeCalendario ? 'Volver al calendario' : 'Volver a la cita' }}
            </x-panel.boton>
        </x-slot:acciones>
    </x-panel.cabecera-pagina>

    @include('panel.citas._formulario', [
        'accion' => route('panel.citas.actualizar', $cita),
        'cancelar' => $regreso,
        'volver' => $desdeCalendario ? 'calendario' : null,
    ])
@endsection
