{{--
    Formulario de cita reutilizable: paginas de crear y editar y modal del calendario (FASE 5).
    Los huecos se piden a panel.api.disponibilidad: nunca se calculan aqui.
--}}
@php
    use App\Models\Cita;

    $esEdicion = $cita->exists;
    $modalidad = old('modalidad', $cita->modalidad ?? 'online');
    $fecha = old('fecha', $cita->fecha?->toDateString() ?? today()->toDateString());
    $hora = old('hora_inicio', $cita->hora_inicio ? substr($cita->hora_inicio, 0, 5) : null);
    $opcionesEstado = collect(Cita::ESTADOS)->map(fn ($e) => $e['texto'])->all();
@endphp

<form method="POST" action="{{ $accion }}" class="formulario-cita" data-formulario-cita novalidate
      data-url-huecos="{{ route('panel.api.disponibilidad') }}"
      data-cita-id="{{ $esEdicion ? $cita->id : '' }}"
      data-duraciones='@json($duraciones)'
      data-dias-con-horario='@json($diasConHorario)'
      data-url-disponibilidad="{{ route('panel.disponibilidad') }}"
      data-url-paciente-telefono="{{ route('panel.api.pacientes.telefono') }}"
      data-url-buscar-pacientes="{{ route('panel.api.pacientes.buscar') }}">
    @csrf
    @if ($esEdicion)
        @method('PUT')
    @endif
    <input type="hidden" name="paciente_id" value="{{ old('paciente_id', $cita->paciente?->id) }}" data-campo-paciente-id>

    @if (! empty($volver))
        <input type="hidden" name="volver" value="{{ $volver }}">
    @endif

    <x-panel.tarjeta titulo="¿Con quién?" icono="fa-regular fa-user"
        subtitulo="El teléfono identifica al paciente: si ya existe, la cita se añade a su ficha.">
        <div class="formulario__rejilla">
            <x-panel.campo name="nombre" etiqueta="Nombre" obligatorio icono="fa-regular fa-user"
                :valor="$cita->paciente?->nombre" autocomplete="off" data-buscador-pacientes />
            <x-panel.campo name="apellidos" etiqueta="Apellidos" :valor="$cita->paciente?->apellidos" autocomplete="off" />
            <x-panel.campo name="telefono" etiqueta="Teléfono" type="tel" obligatorio icono="fa-solid fa-phone"
                :valor="$cita->paciente?->telefono" inputmode="numeric" autocomplete="off"
                ayuda="Solo números. Los espacios se quitan solos." />
            <p class="aviso-telefono" data-aviso-telefono hidden aria-live="polite"></p>
            <x-panel.campo name="email" etiqueta="Email" type="email" icono="fa-regular fa-envelope"
                :valor="$cita->paciente?->email" maxlength="190" autocomplete="off"
                ayuda="Opcional. Se guarda en su ficha y sirve para los documentos." />
            <div class="formulario__ancho">
                <x-panel.campo name="motivo" etiqueta="Motivo de la consulta" type="textarea" :valor="$cita->motivo"
                    rows="3" placeholder="Opcional. Por ejemplo: primera visita, seguimiento…" />
            </div>
        </div>
    </x-panel.tarjeta>

    <x-panel.tarjeta titulo="¿Cuándo?" icono="fa-regular fa-calendar">
        <div class="cuando">
            <fieldset class="cuando__modalidad">
                <legend class="campo__etiqueta">Modalidad <span class="campo__obligatorio" aria-hidden="true">*</span></legend>
                <div class="opciones-modalidad">
                    @foreach (Cita::MODALIDADES as $clave => $datos)
                        <label class="opcion-modalidad">
                            <input type="radio" class="opcion-modalidad__entrada" name="modalidad" value="{{ $clave }}"
                                   @checked($modalidad === $clave) data-campo-modalidad>
                            <span class="opcion-modalidad__caja">
                                <i class="{{ $datos['icono'] }}" aria-hidden="true"></i>
                                {{ $datos['texto'] }}
                                <span class="opcion-modalidad__duracion">{{ $duraciones[$clave] }} min</span>
                            </span>
                        </label>
                    @endforeach
                </div>
                @error('modalidad')<p class="campo__error">{{ $message }}</p>@enderror
            </fieldset>

            <div class="cuando__fecha">
                <x-panel.campo name="fecha" type="date" etiqueta="Día" obligatorio :valor="$fecha"
                    :min="$esEdicion ? null : today()->toDateString()" data-campo-fecha />
                <p class="campo__ayuda" data-dias-horario></p>
            </div>

            <div class="cuando__huecos">
                <p class="campo__etiqueta" id="titulo-huecos">
                    Hora <span class="campo__obligatorio" aria-hidden="true">*</span>
                    <span class="cuando__fecha-texto" data-fecha-texto></span>
                </p>
                <div class="huecos" role="radiogroup" aria-labelledby="titulo-huecos"
                     data-huecos data-hora-seleccionada="{{ $hora }}" aria-live="polite">
                    <p class="huecos__cargando">
                        <i class="fa-solid fa-circle-notch girando" aria-hidden="true"></i> Buscando huecos libres…
                    </p>
                </div>
                @error('hora_inicio')
                    <p class="campo__error"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> {{ $message }}</p>
                @enderror
            </div>
        </div>
    </x-panel.tarjeta>

    <x-panel.tarjeta titulo="Detalles" icono="fa-regular fa-note-sticky">
        <div class="formulario__rejilla">
            <x-panel.select name="estado" etiqueta="Estado" obligatorio :opciones="$opcionesEstado"
                :seleccionado="$cita->estado ?? 'confirmada'" />
            <div class="formulario__ancho">
                <x-panel.campo name="notas_internas" etiqueta="Notas internas" type="textarea" :valor="$cita->notas_internas"
                    rows="3" ayuda="Solo las ves tú. Por ejemplo: «le envío el enlace de la videollamada el día antes»." />
            </div>
        </div>
    </x-panel.tarjeta>

    <div class="formulario__acciones">
        @if ($cancelar)
            <x-panel.boton variante="fantasma" :href="$cancelar">Cancelar</x-panel.boton>
        @else
            <x-panel.boton variante="fantasma" data-cerrar-modal>Cancelar</x-panel.boton>
        @endif
        <x-panel.boton tipo="submit" icono="fa-solid fa-check">{{ $esEdicion ? 'Guardar cambios' : 'Crear cita' }}</x-panel.boton>
    </div>
</form>
