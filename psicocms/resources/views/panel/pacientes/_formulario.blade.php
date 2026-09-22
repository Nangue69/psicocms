{{-- Formulario de paciente (alta manual y edicion). El telefono identifica al paciente. --}}
@php
    use App\Models\Paciente;

    $esEdicion = $paciente->exists;
    $opcionesEstado = collect(Paciente::ESTADOS)->map(fn ($e) => $e['texto'])->all();
@endphp

<form method="POST" action="{{ $accion }}" novalidate class="formulario">
    @csrf
    @if ($esEdicion)
        @method('PUT')
    @endif

    <x-panel.tarjeta titulo="Datos de contacto" icono="fa-regular fa-address-card"
        subtitulo="El teléfono es obligatorio: es lo que identifica a cada paciente en todo el sistema.">
        <div class="formulario__rejilla">
            <x-panel.campo name="nombre" etiqueta="Nombre" obligatorio icono="fa-regular fa-user"
                :valor="$paciente->nombre" maxlength="120" autocomplete="off" />
            <x-panel.campo name="apellidos" etiqueta="Apellidos" :valor="$paciente->apellidos" maxlength="160" autocomplete="off" />
            <x-panel.campo name="telefono" etiqueta="Teléfono" type="tel" obligatorio icono="fa-solid fa-phone"
                :valor="$paciente->telefono" inputmode="numeric" autocomplete="off"
                ayuda="Solo números. Los espacios y el prefijo se quitan solos." />
            <x-panel.campo name="email" etiqueta="Email" type="email" icono="fa-regular fa-envelope"
                :valor="$paciente->email" maxlength="190" autocomplete="off" />
            <x-panel.campo name="direccion" etiqueta="Dirección" :valor="$paciente->direccion" maxlength="190" />
            <x-panel.campo name="ciudad" etiqueta="Ciudad" :valor="$paciente->ciudad" maxlength="120" />
        </div>
    </x-panel.tarjeta>

    <x-panel.tarjeta titulo="Datos personales" icono="fa-regular fa-id-badge">
        <div class="formulario__rejilla">
            <x-panel.campo name="fecha_nacimiento" type="date" etiqueta="Fecha de nacimiento"
                :valor="$paciente->fecha_nacimiento?->toDateString()" :max="today()->toDateString()" />
            <x-panel.select name="genero" etiqueta="Género" obligatorio :opciones="Paciente::GENEROS"
                :seleccionado="$paciente->genero ?? 'sin_especificar'" />
            <x-panel.campo name="dni" etiqueta="DNI o NIE" :valor="$paciente->dni" maxlength="20"
                ayuda="Necesario solo si le vas a dar documentos firmados." />
            <x-panel.select name="estado" etiqueta="Estado" obligatorio :opciones="$opcionesEstado"
                :seleccionado="$paciente->estado ?? 'activo'"
                ayuda="Activo si viene a terapia, pausado si lo ha dejado a medias, de alta si terminó." />
        </div>
    </x-panel.tarjeta>

    <x-panel.tarjeta titulo="Seguimiento" icono="fa-regular fa-clipboard">
        <div class="formulario__pila">
            <x-panel.campo name="motivo_principal" etiqueta="Motivo de consulta" type="textarea" rows="3"
                :valor="$paciente->motivo_principal" maxlength="2000"
                placeholder="Por qué acude: ansiedad, duelo, problemas de pareja…" />
            <x-panel.campo name="notas" etiqueta="Notas" type="textarea" rows="4" :valor="$paciente->notas"
                ayuda="Datos prácticos que quieras recordar. Las notas de cada sesión van en su historia clínica." />

            <div class="consentimiento">
                <x-panel.toggle name="consentimiento_datos" etiqueta="Ha firmado el consentimiento de protección de datos"
                    :marcado="(bool) $paciente->consentimiento_datos" data-campo-consentimiento />
                <x-panel.campo name="fecha_consentimiento" type="date" etiqueta="Fecha de la firma"
                    :valor="$paciente->fecha_consentimiento?->toDateString()" :max="today()->toDateString()" />
            </div>
        </div>
    </x-panel.tarjeta>

    <div class="formulario__acciones">
        <x-panel.boton variante="fantasma" :href="$cancelar">Cancelar</x-panel.boton>
        <x-panel.boton tipo="submit" icono="fa-solid fa-check">{{ $esEdicion ? 'Guardar cambios' : 'Crear paciente' }}</x-panel.boton>
    </div>
</form>
