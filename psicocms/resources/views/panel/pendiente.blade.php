@extends('panel.layouts.app')

@section('titulo', $seccion['titulo'])

@section('contenido')
    <x-panel.cabecera-pagina :titulo="$seccion['titulo']">
        <x-slot:acciones>
            <x-panel.badge tipo="aviso" icono="fa-solid fa-person-digging">En construcción</x-panel.badge>
        </x-slot:acciones>
    </x-panel.cabecera-pagina>

    <x-panel.tarjeta>
        <x-panel.estado-vacio :icono="$seccion['icono']" titulo="Estamos preparando esta sección"
                              :texto="$seccion['descripcion']">
            <x-panel.boton variante="fantasma" :href="route('panel.inicio')" icono="fa-solid fa-arrow-left">
                Volver al inicio
            </x-panel.boton>
        </x-panel.estado-vacio>
    </x-panel.tarjeta>
@endsection
