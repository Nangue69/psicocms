{{-- Anotacion de una sesion: texto con editor y adjuntos privados (imagenes o PDF). --}}
@php
    $esEdicion = $sesion->exists;
@endphp

<form method="POST" action="{{ $accion }}" enctype="multipart/form-data" novalidate class="formulario" data-formulario-sesion>
    @csrf
    @if ($esEdicion)
        @method('PUT')
        <input type="hidden" name="tiene_adjuntos" value="{{ $sesion->adjuntos->isNotEmpty() ? 1 : 0 }}">
    @endif

    <x-panel.tarjeta titulo="La sesión" icono="fa-solid fa-notes-medical">
        <div class="formulario__pila">
            <div class="formulario__rejilla">
                <x-panel.campo name="fecha" type="date" etiqueta="Día de la sesión" obligatorio
                    :valor="old('fecha', $sesion->fecha?->toDateString() ?? today()->toDateString())"
                    :max="today()->toDateString()" />
                <x-panel.select name="cita_id" etiqueta="Cita relacionada" :opciones="$citas"
                    :seleccionado="$sesion->cita_id" vacio="Sin cita concreta"
                    ayuda="Opcional. Sirve para saber a qué cita corresponde esta anotación." />
            </div>

            <x-panel.campo name="titulo" etiqueta="Título" :valor="$sesion->titulo" maxlength="190"
                placeholder="Opcional. Por ejemplo: «Primera sesión» o «Trabajo de exposición»" />

            <x-panel.editor name="contenido" etiqueta="Qué habéis trabajado" :valor="$sesion->contenido" :alto="420"
                placeholder="Lo que quieras recordar de la sesión: cómo llegó, qué trabajasteis, tareas para la próxima…" />
        </div>
    </x-panel.tarjeta>

    <x-panel.tarjeta titulo="Archivos de la sesión" icono="fa-solid fa-paperclip"
        subtitulo="Fotos de tus apuntes o PDF escaneados. Se guardan en privado, fuera de la web.">
        @if ($esEdicion && $sesion->adjuntos->isNotEmpty())
            <ul class="adjuntos-lista">
                @foreach ($sesion->adjuntos as $adjunto)
                    <li class="adjuntos-lista__fila">
                        @if ($adjunto->es_imagen)
                            <img class="adjuntos-lista__miniatura" src="{{ route('panel.historias.adjunto', $adjunto) }}"
                                 alt="{{ $adjunto->nombre_original }}" loading="lazy">
                        @else
                            <span class="adjuntos-lista__miniatura adjuntos-lista__miniatura--pdf">
                                <i class="fa-regular fa-file-pdf" aria-hidden="true"></i>
                            </span>
                        @endif

                        <span class="adjuntos-lista__textos">
                            <a href="{{ route('panel.historias.adjunto', $adjunto) }}" target="_blank" rel="noopener">{{ $adjunto->nombre_original }}</a>
                            <span class="tabla__secundario">{{ number_format($adjunto->tamanio / 1048576, 2, ',', '.') }} MB</span>
                        </span>

                        <button type="button" class="boton boton--texto boton--icono boton--pequeno"
                                data-eliminar-adjunto="{{ route('panel.historias.adjunto.eliminar', $adjunto) }}"
                                data-nombre="{{ $adjunto->nombre_original }}"
                                aria-label="Eliminar {{ $adjunto->nombre_original }}" title="Eliminar archivo">
                            <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
                        </button>
                    </li>
                @endforeach
            </ul>
        @endif

        <div class="subida-archivos" data-subida-archivos>
            <label class="subida-archivos__caja" for="campo-adjuntos">
                <i class="fa-solid fa-cloud-arrow-up" aria-hidden="true"></i>
                <span><strong>Pulsa o arrastra</strong> tus fotos o PDF aquí</span>
                <small>JPG, PNG, WEBP o PDF · hasta 10 MB cada uno · máximo 10 archivos</small>
                <input type="file" id="campo-adjuntos" name="adjuntos[]" multiple
                       accept="image/jpeg,image/png,image/webp,application/pdf" data-entrada-archivos>
            </label>

            <ul class="subida-archivos__lista" data-lista-archivos aria-live="polite"></ul>

            @error('adjuntos')<p class="campo__error">{{ $message }}</p>@enderror
            @foreach ($errors->get('adjuntos.*') as $mensajes)
                <p class="campo__error">{{ $mensajes[0] }}</p>
            @endforeach
        </div>
    </x-panel.tarjeta>

    <div class="formulario__acciones">
        <x-panel.boton variante="fantasma" :href="route('panel.pacientes.historia', $paciente)">Cancelar</x-panel.boton>
        <x-panel.boton tipo="submit" icono="fa-solid fa-check">{{ $esEdicion ? 'Guardar cambios' : 'Guardar en la historia' }}</x-panel.boton>
    </div>
</form>

@push('modales')
    {{-- Fuera del formulario principal: un formulario dentro de otro no es HTML valido --}}
    <form method="POST" action="#" class="solo-lectores" data-formulario-eliminar-adjunto
          data-confirmar-titulo="Eliminar archivo" data-confirmar-boton="Sí, eliminar">
        @csrf
        @method('DELETE')
    </form>
@endpush
