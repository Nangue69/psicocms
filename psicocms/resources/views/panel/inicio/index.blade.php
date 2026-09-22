@extends('panel.layouts.app')

@section('titulo', 'Inicio')

@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/inicio.css') }}">
@endpush

@php
    $hoy = \Illuminate\Support\Str::ucfirst(now()->translatedFormat('l, j \d\e F \d\e Y'));
    $accesos = [
        ['texto' => 'Nueva cita', 'detalle' => 'Apunta una cita por teléfono o en persona', 'icono' => 'fa-solid fa-calendar-plus', 'ruta' => 'panel.citas.index', 'color' => 'primario'],
        ['texto' => 'Calendario', 'detalle' => 'Tu agenda del mes, la semana o el día', 'icono' => 'fa-regular fa-calendar-days', 'ruta' => 'panel.citas.calendario', 'color' => 'salvia'],
        ['texto' => 'Pacientes', 'detalle' => 'Fichas, datos de contacto e historias', 'icono' => 'fa-solid fa-user-group', 'ruta' => 'panel.pacientes.index', 'color' => 'lavanda'],
        ['texto' => 'Disponibilidad', 'detalle' => 'Tus horarios y tus vacaciones', 'icono' => 'fa-regular fa-clock', 'ruta' => 'panel.disponibilidad', 'color' => 'aviso'],
        ['texto' => 'Escribir en el blog', 'detalle' => 'Publica un artículo en tu web', 'icono' => 'fa-solid fa-pen-nib', 'ruta' => 'panel.blog.articulos', 'color' => 'salvia'],
        ['texto' => 'Información de tu web', 'detalle' => 'Contacto, presentación y precios', 'icono' => 'fa-solid fa-globe', 'ruta' => 'panel.web.informacion', 'color' => 'primario'],
    ];
@endphp

@section('contenido')
    <x-panel.cabecera-pagina :titulo="'¡Hola, '.auth()->user()->nombre.'!'" :subtitulo="$hoy">
        <x-slot:acciones>
            <x-panel.boton variante="fantasma" :href="route('publico.inicio')" icono="fa-solid fa-arrow-up-right-from-square"
                           target="_blank" rel="noopener">Ver mi web</x-panel.boton>
            <x-panel.boton :href="route('panel.citas.index')" icono="fa-solid fa-plus">Nueva cita</x-panel.boton>
        </x-slot:acciones>
    </x-panel.cabecera-pagina>

    <x-panel.aviso tipo="info" titulo="Tu panel ya está listo" descartable class="inicio__bienvenida">
        Desde el menú de la izquierda llegas a todo. Muy pronto verás aquí un resumen con tus citas de hoy
        y los datos más importantes de tu consulta.
    </x-panel.aviso>

    <section class="inicio__bloque" aria-labelledby="titulo-accesos">
        <h2 class="inicio__titulo-bloque" id="titulo-accesos">Accesos rápidos</h2>

        <ul class="accesos">
            @foreach ($accesos as $acceso)
                <li>
                    <a class="acceso acceso--{{ $acceso['color'] }}" href="{{ route($acceso['ruta']) }}">
                        <span class="acceso__icono"><i class="{{ $acceso['icono'] }}" aria-hidden="true"></i></span>
                        <span class="acceso__textos">
                            <span class="acceso__titulo">{{ $acceso['texto'] }}</span>
                            <span class="acceso__detalle">{{ $acceso['detalle'] }}</span>
                        </span>
                        <i class="acceso__flecha fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </li>
            @endforeach
        </ul>
    </section>
@endsection
