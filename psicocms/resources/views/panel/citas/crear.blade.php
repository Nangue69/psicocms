@extends('panel.layouts.app')

@section('titulo', 'Nueva cita')

@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/citas.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset_v('js/panel/citas-formulario.js') }}" defer></script>
@endpush

@section('contenido')
    <x-panel.cabecera-pagina titulo="Nueva cita"
        subtitulo="Para las citas que acuerdas por teléfono, WhatsApp, email o en persona." />

    @include('panel.citas._formulario', [
        'accion' => route('panel.citas.guardar'),
        'cancelar' => route('panel.citas.index'),
    ])
@endsection
