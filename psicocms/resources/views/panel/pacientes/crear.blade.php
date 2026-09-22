@extends('panel.layouts.app')

@section('titulo', 'Nuevo paciente')

@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/pacientes.css') }}">
@endpush

@section('contenido')
    <x-panel.cabecera-pagina titulo="Nuevo paciente"
        subtitulo="Para las personas que ya atiendes o que te han escrito por teléfono, WhatsApp o email." />

    @if (session('paciente_existente'))
        @php $existente = \App\Models\Paciente::withTrashed()->find(session('paciente_existente')); @endphp
        @if ($existente)
            <x-panel.aviso tipo="atencion" titulo="Ese teléfono ya está en tu lista" class="pacientes__aviso">
                {{ session('error') }}
                <div class="pacientes__aviso-acciones">
                    @if (session('paciente_existente_borrado'))
                        <form method="POST" action="{{ route('panel.pacientes.restaurar', $existente->id) }}">
                            @csrf
                            <x-panel.boton tipo="submit" tamano="pequeno" icono="fa-solid fa-rotate-left">Recuperar su ficha</x-panel.boton>
                        </form>
                    @else
                        <x-panel.boton tamano="pequeno" icono="fa-regular fa-eye" :href="route('panel.pacientes.ver', $existente)">
                            Ir a la ficha de {{ $existente->nombre_completo }}
                        </x-panel.boton>
                    @endif
                </div>
            </x-panel.aviso>
        @endif
    @endif

    @include('panel.pacientes._formulario', [
        'accion' => route('panel.pacientes.guardar'),
        'cancelar' => route('panel.pacientes.index'),
    ])
@endsection
