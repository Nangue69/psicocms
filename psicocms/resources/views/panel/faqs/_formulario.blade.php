{{-- Pregunta frecuente: pregunta corta, respuesta con formato y si se ve o no en la web. --}}
@php $esEdicion = $faq->exists; @endphp

<form method="POST" action="{{ $accion }}" novalidate class="formulario">
    @csrf
    @if ($esEdicion)
        @method('PUT')
    @endif

    <x-panel.tarjeta titulo="La pregunta y su respuesta" icono="fa-regular fa-circle-question">
        <div class="formulario__pila">
            <x-panel.campo name="pregunta" etiqueta="Pregunta" obligatorio :valor="$faq->pregunta" maxlength="255"
                placeholder="Por ejemplo: ¿Cuánto dura una sesión?" />

            <x-panel.editor name="respuesta" etiqueta="Respuesta" :valor="$faq->respuesta" :alto="320"
                placeholder="Contesta como si lo explicaras por teléfono: claro, breve y cercano." />

            <x-panel.toggle name="activa" etiqueta="Mostrar esta pregunta en mi web"
                descripcion="Si la desactivas, la guardas pero no se ve."
                :marcado="(bool) ($faq->activa ?? true)" />
        </div>
    </x-panel.tarjeta>

    <div class="formulario__acciones">
        <x-panel.boton variante="fantasma" :href="route('panel.faqs')">Cancelar</x-panel.boton>
        <x-panel.boton tipo="submit" icono="fa-solid fa-check">{{ $esEdicion ? 'Guardar cambios' : 'Crear pregunta' }}</x-panel.boton>
    </div>
</form>
