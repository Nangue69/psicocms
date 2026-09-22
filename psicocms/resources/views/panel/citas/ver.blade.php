@extends('panel.layouts.app')

@section('titulo', 'Cita')

@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/citas.css') }}">
@endpush

@php
    use App\Support\Telefono;

    $paciente = $cita->paciente;
    $accionesEstado = [
        'confirmada' => ['Confirmar', 'fa-solid fa-check'],
        'completada' => ['Marcar como completada', 'fa-solid fa-flag-checkered'],
        'no_asistio' => ['No asistió', 'fa-solid fa-user-slash'],
        'cancelada' => ['Cancelar la cita', 'fa-solid fa-ban'],
        'pendiente' => ['Volver a pendiente', 'fa-regular fa-hourglass-half'],
    ];
@endphp

@section('contenido')
    <x-panel.cabecera-pagina :titulo="'Cita con '.($paciente?->nombre_completo ?? 'paciente')" :subtitulo="$cita->fecha_larga">
        <x-slot:acciones>
            <x-panel.boton variante="fantasma" :href="route('panel.citas.index')" icono="fa-solid fa-arrow-left">Volver</x-panel.boton>
            @if ($cita->estado === 'completada' && $paciente)
                <x-panel.boton variante="secundario" icono="fa-solid fa-notes-medical"
                    :href="route('panel.historias.crear', ['paciente' => $paciente, 'cita' => $cita->id])">
                    Anotar sesión
                </x-panel.boton>
            @endif
            <x-panel.boton :href="route('panel.citas.editar', $cita)" icono="fa-solid fa-pen">Editar</x-panel.boton>
        </x-slot:acciones>
    </x-panel.cabecera-pagina>

    <div class="cita-detalle">
        <x-panel.tarjeta titulo="Datos de la cita" icono="fa-regular fa-calendar-check">
            <dl class="datos">
                <div class="datos__fila">
                    <dt>Fecha</dt>
                    <dd>{{ $cita->fecha_larga }}</dd>
                </div>
                <div class="datos__fila">
                    <dt>Hora</dt>
                    <dd>{{ $cita->inicio }} – {{ $cita->fin }}</dd>
                </div>
                <div class="datos__fila">
                    <dt>Modalidad</dt>
                    <dd><x-panel.badge-modalidad :modalidad="$cita->modalidad" /></dd>
                </div>
                <div class="datos__fila">
                    <dt>Estado</dt>
                    <dd><x-panel.badge-estado :estado="$cita->estado" /></dd>
                </div>
                <div class="datos__fila">
                    <dt>Origen</dt>
                    <dd>{{ $cita->origen === 'publica' ? 'Reservada desde tu web' : 'Apuntada por ti' }}</dd>
                </div>
                <div class="datos__fila">
                    <dt>Motivo</dt>
                    <dd>{{ $cita->motivo ?: '—' }}</dd>
                </div>
                <div class="datos__fila">
                    <dt>Notas internas</dt>
                    <dd class="datos__texto">{{ $cita->notas_internas ?: '—' }}</dd>
                </div>
            </dl>

            <x-slot:pie>
                <div class="cita-detalle__estados">
                    <span class="cita-detalle__etiqueta">Cambiar estado:</span>
                    @foreach ($accionesEstado as $estado => [$texto, $icono])
                        @continue($estado === $cita->estado)
                        <form method="POST" action="{{ route('panel.citas.estado', $cita) }}"
                              @if ($estado === 'cancelada')
                                  data-confirmar="¿Cancelar la cita de {{ $cita->descripcion }}? El hueco quedará libre para otras reservas."
                                  data-confirmar-titulo="Cancelar cita" data-confirmar-boton="Sí, cancelar"
                              @endif>
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="estado" value="{{ $estado }}">
                            <x-panel.boton tipo="submit" :variante="$estado === 'cancelada' ? 'texto' : 'fantasma'" tamano="pequeno" :icono="$icono">
                                {{ $texto }}
                            </x-panel.boton>
                        </form>
                    @endforeach
                </div>
            </x-slot:pie>
        </x-panel.tarjeta>

        <div class="cita-detalle__lateral">
            <x-panel.tarjeta titulo="Paciente" icono="fa-regular fa-user">
                @if ($paciente)
                    <div class="paciente-mini">
                        <span class="avatar">{{ $paciente->iniciales }}</span>
                        <span>
                            <strong><a href="{{ route('panel.pacientes.ver', $paciente) }}">{{ $paciente->nombre_completo }}</a></strong>
                            <span class="tabla__secundario">{{ Telefono::formatear($paciente->telefono) }}</span>
                        </span>
                    </div>
                    <div class="paciente-mini__acciones">
                        <x-panel.boton variante="secundario" tamano="pequeno" icono="fa-regular fa-address-card"
                            :href="route('panel.pacientes.ver', $paciente)">Ver ficha</x-panel.boton>
                        <x-panel.boton variante="secundario" tamano="pequeno" icono="fa-solid fa-phone"
                            :href="'tel:'.Telefono::paraEnlace($paciente->telefono)">Llamar</x-panel.boton>
                        <x-panel.boton variante="secundario" tamano="pequeno" icono="fa-brands fa-whatsapp"
                            :href="'https://wa.me/'.Telefono::paraWhatsapp($paciente->telefono)" target="_blank" rel="noopener">WhatsApp</x-panel.boton>
                        @if ($paciente->email)
                            <x-panel.boton variante="secundario" tamano="pequeno" icono="fa-regular fa-envelope"
                                :href="'mailto:'.$paciente->email">Email</x-panel.boton>
                        @endif
                    </div>
                @else
                    <p class="tabla__secundario">No se encuentra el paciente de esta cita.</p>
                @endif
            </x-panel.tarjeta>

            <x-panel.tarjeta>
                <form method="POST" action="{{ route('panel.citas.eliminar', $cita) }}"
                      data-confirmar="¿Seguro que quieres eliminar la cita de {{ $cita->descripcion }}?"
                      data-confirmar-titulo="Eliminar cita" data-confirmar-boton="Sí, eliminar">
                    @csrf
                    @method('DELETE')
                    <x-panel.boton tipo="submit" variante="peligro" icono="fa-solid fa-trash-can" bloque>Eliminar cita</x-panel.boton>
                </form>
            </x-panel.tarjeta>
        </div>
    </div>
@endsection
