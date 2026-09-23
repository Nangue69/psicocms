@extends('panel.layouts.app')

@section('titulo', 'Nueva pregunta')

@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/faqs.css') }}">
@endpush

@section('contenido')
    <x-panel.cabecera-pagina titulo="Nueva pregunta frecuente"
        subtitulo="Resuelve de antemano una duda habitual de tus pacientes.">
        <x-slot:acciones>
            <x-panel.boton variante="fantasma" :href="route('panel.faqs')" icono="fa-solid fa-arrow-left">Volver</x-panel.boton>
        </x-slot:acciones>
    </x-panel.cabecera-pagina>

    @include('panel.faqs._formulario', ['accion' => route('panel.faqs.guardar')])
@endsection
