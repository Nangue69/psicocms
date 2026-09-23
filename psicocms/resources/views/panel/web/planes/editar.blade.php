@extends('panel.layouts.app')

@section('titulo', 'Editar plan')

@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/web.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset_v('js/panel/web.js') }}" defer></script>
@endpush

@section('contenido')
    <x-panel.cabecera-pagina titulo="Editar plan" :subtitulo="$plan->nombre">
        <x-slot:acciones>
            <x-panel.boton variante="fantasma" :href="route('panel.web.planes')" icono="fa-solid fa-arrow-left">Volver</x-panel.boton>
            <form method="POST" action="{{ route('panel.web.planes.eliminar', $plan) }}"
                  data-confirmar="¿Seguro que quieres eliminar el plan «{{ $plan->nombre }}»?"
                  data-confirmar-titulo="Eliminar plan" data-confirmar-boton="Sí, eliminar">
                @csrf
                @method('DELETE')
                <x-panel.boton tipo="submit" variante="texto" icono="fa-solid fa-trash-can">Eliminar</x-panel.boton>
            </form>
        </x-slot:acciones>
    </x-panel.cabecera-pagina>

    @include('panel.web.planes._formulario', ['accion' => route('panel.web.planes.actualizar', $plan)])
@endsection
