@extends('panel.layouts.app')

@section('titulo', 'Editar pregunta')

@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/faqs.css') }}">
@endpush

@section('contenido')
    <x-panel.cabecera-pagina titulo="Editar pregunta" :subtitulo="$faq->pregunta">
        <x-slot:acciones>
            <x-panel.boton variante="fantasma" :href="route('panel.faqs')" icono="fa-solid fa-arrow-left">Volver</x-panel.boton>
            <form method="POST" action="{{ route('panel.faqs.eliminar', $faq) }}"
                  data-confirmar="¿Seguro que quieres eliminar la pregunta «{{ $faq->pregunta }}»?"
                  data-confirmar-titulo="Eliminar pregunta" data-confirmar-boton="Sí, eliminar">
                @csrf
                @method('DELETE')
                <x-panel.boton tipo="submit" variante="texto" icono="fa-solid fa-trash-can">Eliminar</x-panel.boton>
            </form>
        </x-slot:acciones>
    </x-panel.cabecera-pagina>

    @include('panel.faqs._formulario', ['accion' => route('panel.faqs.actualizar', $faq)])
@endsection
