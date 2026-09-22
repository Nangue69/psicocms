@extends('panel.layouts.app')

@section('titulo', 'Guía de componentes')

@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/guia-componentes.css') }}">
@endpush

@section('contenido')
    <x-panel.cabecera-pagina titulo="Guía de componentes"
        subtitulo="Escaparate de las piezas reutilizables del panel. Esta página solo existe en entorno local.">
        <x-slot:acciones>
            <x-panel.boton variante="fantasma" icono="fa-solid fa-bell" data-toast="Esto es una notificación de ejemplo" data-toast-tipo="exito">
                Probar notificación
            </x-panel.boton>
            <x-panel.boton icono="fa-regular fa-window-restore" data-abrir-modal="modal-ejemplo">Abrir modal</x-panel.boton>
        </x-slot:acciones>
    </x-panel.cabecera-pagina>

    <div class="guia">
        <section class="guia__seccion">
            <h2 class="guia__titulo">Tarjetas de estadística</h2>
            <div class="rejilla-tarjetas">
                <x-panel.tarjeta-estadistica etiqueta="Citas de hoy" valor="5" icono="fa-regular fa-calendar-check" />
                <x-panel.tarjeta-estadistica etiqueta="Pacientes activos" valor="42" icono="fa-solid fa-user-group" color="salvia" />
                <x-panel.tarjeta-estadistica etiqueta="Artículos" valor="18" icono="fa-regular fa-newspaper" color="lavanda" detalle="3 borradores" />
                <x-panel.tarjeta-estadistica etiqueta="Pendientes" valor="2" icono="fa-solid fa-hourglass-half" color="aviso" :href="route('panel.inicio')" />
            </div>
        </section>

        <section class="guia__seccion">
            <h2 class="guia__titulo">Botones y etiquetas</h2>
            <x-panel.tarjeta>
                <div class="guia__fila">
                    <x-panel.boton icono="fa-solid fa-plus">Primario</x-panel.boton>
                    <x-panel.boton variante="secundario">Secundario</x-panel.boton>
                    <x-panel.boton variante="fantasma">Fantasma</x-panel.boton>
                    <x-panel.boton variante="texto">Texto</x-panel.boton>
                    <x-panel.boton variante="peligro" icono="fa-solid fa-trash-can">Peligro</x-panel.boton>
                    <x-panel.boton tamano="pequeno">Pequeño</x-panel.boton>
                    <x-panel.boton variante="fantasma" solo-icono icono="fa-solid fa-pen" aria-label="Editar" />
                    <x-panel.boton disabled>Desactivado</x-panel.boton>
                </div>
                <div class="guia__fila">
                    <x-panel.badge>Neutro</x-panel.badge>
                    <x-panel.badge tipo="primario" icono="fa-solid fa-video">Online</x-panel.badge>
                    <x-panel.badge tipo="salvia" icono="fa-solid fa-couch">Presencial</x-panel.badge>
                    <x-panel.badge tipo="lavanda">Lavanda</x-panel.badge>
                    <x-panel.badge tipo="exito">Confirmada</x-panel.badge>
                    <x-panel.badge tipo="aviso">Pendiente</x-panel.badge>
                    <x-panel.badge tipo="peligro">Cancelada</x-panel.badge>
                </div>
            </x-panel.tarjeta>
        </section>

        <section class="guia__seccion">
            <h2 class="guia__titulo">Avisos</h2>
            <x-panel.aviso tipo="info" titulo="Información">Un mensaje neutro para orientar.</x-panel.aviso>
            <x-panel.aviso tipo="exito">Los cambios se han guardado correctamente.</x-panel.aviso>
            <x-panel.aviso tipo="atencion" descartable>Has cambiado la duración de tus sesiones: revisa tus huecos. (Se puede cerrar)</x-panel.aviso>
            <x-panel.aviso tipo="error">No se ha podido guardar. Inténtalo de nuevo.</x-panel.aviso>
        </section>

        <section class="guia__seccion">
            <h2 class="guia__titulo">Formulario</h2>
            <x-panel.tarjeta titulo="Datos de ejemplo" subtitulo="Campos, selector, interruptor y subida de imagen" icono="fa-regular fa-pen-to-square">
                <form class="formulario" method="GET" action="{{ route('panel.componentes') }}">
                    <div class="formulario__rejilla">
                        <x-panel.campo name="nombre" etiqueta="Nombre" obligatorio icono="fa-regular fa-user" placeholder="Ana García" />
                        <x-panel.campo name="telefono" etiqueta="Teléfono" type="tel" icono="fa-solid fa-phone" ayuda="Solo números." />
                        <x-panel.select name="modalidad" etiqueta="Modalidad" vacio="Elige una opción"
                            :opciones="['online' => 'Online', 'presencial' => 'Presencial']" />
                        <x-panel.campo name="fecha" etiqueta="Fecha" type="date" />
                        <div class="formulario__ancho">
                            <x-panel.campo name="notas" etiqueta="Notas" type="textarea" placeholder="Escribe aquí…" />
                        </div>
                        <div class="formulario__ancho">
                            <x-panel.toggle name="vacaciones" etiqueta="Modo vacaciones"
                                descripcion="Pausa las nuevas reservas sin cancelar las que ya tienes." />
                        </div>
                        <div class="formulario__ancho">
                            <x-panel.subida-imagen name="imagen" etiqueta="Imagen destacada" />
                        </div>
                    </div>
                    <div class="formulario__acciones">
                        <x-panel.boton variante="fantasma" tipo="reset">Deshacer</x-panel.boton>
                        <x-panel.boton tipo="submit" icono="fa-solid fa-check">Guardar</x-panel.boton>
                    </div>
                </form>
            </x-panel.tarjeta>
        </section>

        <section class="guia__seccion">
            <h2 class="guia__titulo">Tabla, filtros y paginación</h2>
            <x-panel.tarjeta titulo="Pacientes" sin-relleno>
                <x-slot:acciones>
                    <x-panel.boton tamano="pequeno" icono="fa-solid fa-plus">Añadir</x-panel.boton>
                </x-slot:acciones>

                <div class="guia__filtros">
                    <x-panel.filtros>
                        <x-panel.campo name="buscar" icono="fa-solid fa-magnifying-glass" placeholder="Buscar por nombre…" aria-label="Buscar" />
                        <x-panel.select name="filtro_modalidad" vacio="Todas las modalidades" aria-label="Modalidad"
                            :opciones="['online' => 'Online', 'presencial' => 'Presencial']" />
                    </x-panel.filtros>
                </div>

                <x-panel.tabla descripcion="Pacientes de ejemplo">
                    <x-slot:cabecera>
                        <th scope="col">Paciente</th>
                        <th scope="col">Teléfono</th>
                        <th scope="col">Modalidad</th>
                        <th scope="col" class="tabla__celda-acciones">Acciones</th>
                    </x-slot:cabecera>

                    @foreach ($paginador as $fila)
                        <tr>
                            <td>
                                <span class="tabla__persona">
                                    <span class="avatar">PE</span>
                                    {{ $fila['nombre'] }}
                                </span>
                            </td>
                            <td>{{ $fila['telefono'] }}</td>
                            <td>
                                @if ($fila['modalidad'] === 'online')
                                    <x-panel.badge tipo="primario" icono="fa-solid fa-video">Online</x-panel.badge>
                                @else
                                    <x-panel.badge tipo="salvia" icono="fa-solid fa-couch">Presencial</x-panel.badge>
                                @endif
                            </td>
                            <td class="tabla__celda-acciones">
                                <span class="tabla__acciones">
                                    <x-panel.boton variante="texto" solo-icono icono="fa-solid fa-pen" aria-label="Editar" />
                                    <form method="GET" action="{{ route('panel.componentes') }}"
                                          data-confirmar="¿Seguro que quieres borrar a {{ $fila['nombre'] }}? (Es solo una prueba: no se borra nada)"
                                          data-confirmar-titulo="Borrar paciente">
                                        <x-panel.boton tipo="submit" variante="texto" solo-icono icono="fa-solid fa-trash-can" aria-label="Borrar" />
                                    </form>
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </x-panel.tabla>

                <x-slot:pie>
                    <x-panel.paginacion :paginador="$paginador" elemento="pacientes" />
                </x-slot:pie>
            </x-panel.tarjeta>
        </section>

        <section class="guia__seccion">
            <h2 class="guia__titulo">Estado vacío</h2>
            <x-panel.tarjeta>
                <x-panel.estado-vacio icono="fa-regular fa-calendar" titulo="Todavía no tienes citas"
                    texto="Cuando alguien reserve desde tu web, o cuando apuntes una cita a mano, aparecerá aquí.">
                    <x-panel.boton icono="fa-solid fa-plus">Crear la primera cita</x-panel.boton>
                </x-panel.estado-vacio>
            </x-panel.tarjeta>
        </section>
    </div>
@endsection

@push('modales')
    <x-panel.modal id="modal-ejemplo" titulo="Modal de ejemplo" icono="fa-regular fa-window-restore">
        <p>Se cierra con la X, con «Cerrar», pulsando fuera o con la tecla Esc. El foco se queda dentro mientras está abierto.</p>
        <x-slot:pie>
            <x-panel.boton variante="fantasma" data-cerrar-modal>Cerrar</x-panel.boton>
            <x-panel.boton data-cerrar-modal data-toast="Acción confirmada" data-toast-tipo="exito">Aceptar</x-panel.boton>
        </x-slot:pie>
    </x-panel.modal>
@endpush
