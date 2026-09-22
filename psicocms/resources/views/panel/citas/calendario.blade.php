@extends('panel.layouts.app')

@section('titulo', 'Calendario')

@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/citas.css') }}">
    <link rel="stylesheet" href="{{ asset_v('css/panel/calendario.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset_v('vendor/fullcalendar/index.global.min.js') }}" defer></script>
    <script src="{{ asset_v('vendor/fullcalendar/locale-es.global.min.js') }}" defer></script>
    <script src="{{ asset_v('js/panel/citas-formulario.js') }}" defer></script>
    <script src="{{ asset_v('js/panel/calendario.js') }}" defer></script>
@endpush

@php
    use App\Models\Cita;
@endphp

@section('contenido')
    @unless ($tieneHorarios)
        <x-panel.aviso tipo="atencion" titulo="Todavía no has marcado tus horas de consulta" class="calendario__aviso">
            Puedes apuntar citas igualmente, pero el calendario sombreará todo el día hasta que configures tu horario.
            <a href="{{ route('panel.disponibilidad') }}">Ir a Disponibilidad</a>
        </x-panel.aviso>
    @endunless

    <div class="calendario" data-calendario-pagina data-configuracion='@json($configuracion)'>
        <section class="calendario__principal" aria-labelledby="calendario-titulo">
            <header class="calendario__barra">
                <h1 class="calendario__titulo" id="calendario-titulo">
                    <span class="solo-lectores">Calendario de citas:</span>
                    <span data-calendario-titulo>{{ ucfirst(\Illuminate\Support\Carbon::parse($fechaInicial)->translatedFormat('F Y')) }}</span>
                </h1>

                <div class="calendario__navegacion">
                    <button type="button" class="calendario__flecha" data-calendario-accion="anterior" aria-label="Anterior">
                        <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="calendario__hoy" data-calendario-accion="hoy">Hoy</button>
                    <button type="button" class="calendario__flecha" data-calendario-accion="siguiente" aria-label="Siguiente">
                        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                    </button>
                </div>

                <div class="segmentos calendario__vistas" role="group" aria-label="Cómo ver el calendario">
                    <button type="button" class="segmentos__opcion calendario__vista" data-vista="dayGridMonth" aria-pressed="false">Mes</button>
                    <button type="button" class="segmentos__opcion calendario__vista" data-vista="timeGridWeek" aria-pressed="false">Semana</button>
                    <button type="button" class="segmentos__opcion calendario__vista" data-vista="timeGridDay" aria-pressed="false">Día</button>
                </div>
            </header>

            <div class="calendario__lienzo">
                <div class="calendario__cargando" data-calendario-cargando hidden>
                    <i class="fa-solid fa-circle-notch girando" aria-hidden="true"></i> Cargando citas…
                </div>
                <div data-calendario></div>
            </div>

            <ul class="calendario__leyenda" aria-label="Leyenda">
                <li><span class="calendario__muestra calendario__muestra--online"></span> Online</li>
                <li><span class="calendario__muestra calendario__muestra--presencial"></span> Presencial</li>
                <li><span class="calendario__muestra calendario__muestra--cancelada"></span> Cancelada</li>
                <li><span class="calendario__muestra calendario__muestra--vacaciones"></span> Vacaciones</li>
                <li><span class="calendario__muestra calendario__muestra--fuera"></span> Fuera de tu horario</li>
            </ul>

            <p class="calendario__pista">
                <i class="fa-regular fa-lightbulb" aria-hidden="true"></i>
                Pulsa un día para ver su agenda, o una hora en «Semana» o «Día» para apuntar una cita.
                Arrastra una cita para cambiarla de día u hora: solo se moverá si el nuevo hueco está libre.
            </p>
        </section>

        <aside class="calendario__lateral" aria-labelledby="agenda-titulo">
            <x-panel.boton bloque icono="fa-solid fa-circle-plus" class="calendario__nueva" data-nueva-cita>Nueva cita</x-panel.boton>

            <section class="agenda">
                <header class="agenda__cabecera">
                    <h2 class="agenda__titulo" id="agenda-titulo">Agenda del día</h2>
                    <p class="agenda__fecha">
                        <i class="fa-regular fa-calendar" aria-hidden="true"></i>
                        <span data-agenda-fecha></span>
                    </p>
                </header>

                <div class="agenda__cuerpo" aria-live="polite">
                    <p class="agenda__vacaciones" data-agenda-vacaciones hidden>
                        <i class="fa-solid fa-umbrella-beach" aria-hidden="true"></i>
                        <span data-agenda-vacaciones-texto></span>
                    </p>

                    <ol class="agenda__lista" data-agenda-lista></ol>

                    <x-panel.estado-vacio icono="fa-solid fa-mug-hot" titulo="No hay citas este día"
                        texto="Disfruta del hueco o apunta una cita nueva." class="agenda__vacia" data-agenda-vacia hidden>
                        <x-panel.boton variante="secundario" tamano="pequeno" icono="fa-solid fa-plus" data-agenda-nueva>
                            Apuntar una cita
                        </x-panel.boton>
                    </x-panel.estado-vacio>
                </div>
            </section>
        </aside>
    </div>
@endsection

@push('modales')
    <x-panel.modal id="modal-nueva-cita" titulo="Nueva cita" icono="fa-regular fa-calendar-plus" tamano="grande"
        class="modal-nueva-cita" data-abrir-al-cargar="{{ $abrirNuevaCita ? '1' : '0' }}">
        @include('panel.citas._formulario', [
            'accion' => route('panel.citas.guardar'),
            'cancelar' => null,
            'volver' => 'calendario',
        ])
    </x-panel.modal>

    <x-panel.modal id="modal-detalle-cita" titulo="Cita" icono="fa-regular fa-calendar-check" class="modal-detalle-cita">
        <div class="detalle-cita">
            <div class="paciente-mini">
                <span class="avatar" data-detalle="iniciales"></span>
                <span>
                    <strong data-detalle="paciente"></strong>
                    <span class="tabla__secundario" data-detalle="telefono"></span>
                </span>
            </div>

            <div class="paciente-mini__acciones" data-detalle-contacto>
                <x-panel.boton variante="secundario" tamano="pequeno" icono="fa-regular fa-address-card" href="#" data-detalle-enlace="ficha">Ver ficha</x-panel.boton>
                <x-panel.boton variante="secundario" tamano="pequeno" icono="fa-solid fa-phone" href="#" data-detalle-enlace="llamar">Llamar</x-panel.boton>
                <x-panel.boton variante="secundario" tamano="pequeno" icono="fa-brands fa-whatsapp" href="#" target="_blank" rel="noopener" data-detalle-enlace="whatsapp">WhatsApp</x-panel.boton>
                <x-panel.boton variante="secundario" tamano="pequeno" icono="fa-regular fa-envelope" href="#" data-detalle-enlace="email">Email</x-panel.boton>
            </div>

            <dl class="datos">
                <div class="datos__fila">
                    <dt>Fecha</dt>
                    <dd data-detalle="fecha"></dd>
                </div>
                <div class="datos__fila">
                    <dt>Hora</dt>
                    <dd data-detalle="hora"></dd>
                </div>
                <div class="datos__fila">
                    <dt>Modalidad</dt>
                    <dd><span class="badge" data-detalle-modalidad><i aria-hidden="true"></i> <span></span></span></dd>
                </div>
                <div class="datos__fila">
                    <dt><label for="detalle-estado">Estado</label></dt>
                    <dd>
                        <select id="detalle-estado" class="selector-estado" data-detalle-estado>
                            @foreach (Cita::ESTADOS as $valor => $estado)
                                <option value="{{ $valor }}">{{ $estado['texto'] }}</option>
                            @endforeach
                        </select>
                    </dd>
                </div>
                <div class="datos__fila">
                    <dt>Origen</dt>
                    <dd data-detalle="origen"></dd>
                </div>
                <div class="datos__fila" data-detalle-fila="motivo">
                    <dt>Motivo</dt>
                    <dd class="datos__texto" data-detalle="motivo"></dd>
                </div>
                <div class="datos__fila" data-detalle-fila="notas">
                    <dt>Notas internas</dt>
                    <dd class="datos__texto" data-detalle="notas"></dd>
                </div>
            </dl>

            <p class="detalle-cita__aviso" data-detalle-no-movible hidden>
                <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                Esta cita no se puede arrastrar porque ya ha pasado o no está pendiente ni confirmada.
            </p>
        </div>

        <x-slot:pie>
            <form method="POST" action="#" class="detalle-cita__eliminar" data-detalle-eliminar
                  data-confirmar="" data-confirmar-titulo="Eliminar cita" data-confirmar-boton="Sí, eliminar">
                @csrf
                @method('DELETE')
                <input type="hidden" name="volver" value="calendario">
                <x-panel.boton tipo="submit" variante="texto" tamano="pequeno" icono="fa-solid fa-trash-can">Eliminar</x-panel.boton>
            </form>
            <x-panel.boton variante="fantasma" tamano="pequeno" icono="fa-regular fa-eye" href="#" data-detalle-enlace="ver">Ver ficha de la cita</x-panel.boton>
            <x-panel.boton tamano="pequeno" icono="fa-solid fa-pen" href="#" data-detalle-enlace="editar">Editar</x-panel.boton>
        </x-slot:pie>
    </x-panel.modal>
@endpush
