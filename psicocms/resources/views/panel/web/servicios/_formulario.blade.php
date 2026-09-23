{{-- Servicio: lo que aparece en la sección «Servicios» de la web. --}}
@php $esEdicion = $servicio->exists; @endphp

<form method="POST" action="{{ $accion }}" enctype="multipart/form-data" novalidate class="formulario">
    @csrf
    @if ($esEdicion)
        @method('PUT')
    @endif

    <div class="web__columnas">
        <x-panel.tarjeta titulo="El servicio" icono="fa-solid fa-hand-holding-heart">
            <div class="formulario__pila">
                <x-panel.campo name="titulo" etiqueta="Nombre del servicio" obligatorio :valor="$servicio->titulo"
                    maxlength="190" placeholder="Por ejemplo: Terapia individual" />

                <x-panel.campo name="descripcion_corta" etiqueta="Frase corta" :valor="$servicio->descripcion_corta"
                    maxlength="190" ayuda="Una línea que se ve en la tarjeta del servicio." />

                <x-panel.editor name="descripcion" etiqueta="Descripción completa" :valor="$servicio->descripcion" :alto="300"
                    placeholder="Explica en qué consiste, a quién va dirigido y cómo se trabaja." />
            </div>
        </x-panel.tarjeta>

        <div class="web__lateral">
            <x-panel.tarjeta titulo="Cómo se ve" icono="fa-regular fa-image">
                <div class="formulario__pila">
                    <x-panel.selector-icono :valor="$servicio->icono" etiqueta="Icono" />

                    <div class="servicio-imagen">
                        <x-panel.subida-imagen name="imagen" etiqueta="Imagen (opcional)"
                            :actual="\App\Support\Imagenes::url($servicio->imagen)"
                            ayuda="Se recorta en formato 4:3. Si no pones ninguna, se usa el icono." />

                        @if ($servicio->imagen)
                            <label class="casilla">
                                <input type="checkbox" name="quitar_imagen" value="1" @checked(old('quitar_imagen'))>
                                Quitar la imagen actual
                            </label>
                        @endif
                    </div>

                    <x-panel.toggle name="activo" etiqueta="Mostrar en mi web"
                        descripcion="Si lo desactivas, lo guardas pero no se ve."
                        :marcado="(bool) ($servicio->activo ?? true)" />
                </div>
            </x-panel.tarjeta>
        </div>
    </div>

    <div class="formulario__acciones">
        <x-panel.boton variante="fantasma" :href="route('panel.web.servicios')">Cancelar</x-panel.boton>
        <x-panel.boton tipo="submit" icono="fa-solid fa-check">{{ $esEdicion ? 'Guardar cambios' : 'Crear servicio' }}</x-panel.boton>
    </div>
</form>
