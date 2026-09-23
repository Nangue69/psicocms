{{-- Plan de precios: lo que se ve en la sección «Planes y precios» de la web. --}}
@php
    use App\Models\Cita;

    $esEdicion = $plan->exists;
    $caracteristicas = old('caracteristicas', $plan->caracteristicas ?: ['']);
    $opcionesModalidad = collect(Cita::MODALIDADES)->map(fn ($m) => $m['texto'])->all();
@endphp

<form method="POST" action="{{ $accion }}" novalidate class="formulario">
    @csrf
    @if ($esEdicion)
        @method('PUT')
    @endif

    <div class="web__columnas">
        <x-panel.tarjeta titulo="El plan" icono="fa-solid fa-euro-sign">
            <div class="formulario__pila">
                <div class="formulario__rejilla">
                    <x-panel.campo name="nombre" etiqueta="Nombre del plan" obligatorio :valor="$plan->nombre"
                        maxlength="120" placeholder="Por ejemplo: Sesión online" />

                    <x-panel.select name="modalidad" etiqueta="Modalidad" obligatorio :opciones="$opcionesModalidad"
                        :seleccionado="$plan->modalidad ?? 'online'" />

                    <x-panel.campo name="precio" etiqueta="Precio (€)" obligatorio type="text" inputmode="decimal"
                        :valor="$plan->precio !== null ? rtrim(rtrim(number_format((float) $plan->precio, 2, ',', ''), '0'), ',') : ''"
                        placeholder="50" ayuda="Solo el número. Puedes usar coma para los céntimos." />

                    <x-panel.campo name="periodo" etiqueta="¿A qué corresponde?" obligatorio :valor="$plan->periodo ?? 'sesión'"
                        maxlength="40" ayuda="Se muestra detrás del precio: «50 € / sesión»." />
                </div>

                <div class="campo">
                    <span class="campo__etiqueta">Qué incluye</span>
                    <ul class="caracteristicas" data-caracteristicas>
                        @foreach ($caracteristicas as $caracteristica)
                            <li class="caracteristica">
                                <input type="text" name="caracteristicas[]" class="campo__control" maxlength="190"
                                       value="{{ $caracteristica }}" placeholder="Por ejemplo: sesión de 50 minutos">
                                <button type="button" class="boton boton--texto boton--icono boton--pequeno"
                                        data-quitar-caracteristica aria-label="Quitar esta ventaja" title="Quitar">
                                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                                </button>
                            </li>
                        @endforeach
                    </ul>

                    <x-panel.boton variante="secundario" tamano="pequeno" icono="fa-solid fa-plus" data-anadir-caracteristica>
                        Añadir ventaja
                    </x-panel.boton>
                    <p class="campo__ayuda">Las líneas vacías no se guardan. Máximo 12.</p>
                    @error('caracteristicas')<p class="campo__error">{{ $message }}</p>@enderror
                </div>
            </div>
        </x-panel.tarjeta>

        <div class="web__lateral">
            <x-panel.tarjeta titulo="Cómo se ve" icono="fa-regular fa-image">
                <div class="formulario__pila">
                    <x-panel.selector-icono :valor="$plan->icono ?? 'fa-solid fa-video'" etiqueta="Icono" />

                    <x-panel.toggle name="destacado" etiqueta="Destacar este plan"
                        descripcion="Sale resaltado. Solo puede haber uno destacado."
                        :marcado="(bool) $plan->destacado" />

                    <x-panel.toggle name="activo" etiqueta="Mostrar en mi web"
                        :marcado="(bool) ($plan->activo ?? true)" />
                </div>
            </x-panel.tarjeta>
        </div>
    </div>

    <div class="formulario__acciones">
        <x-panel.boton variante="fantasma" :href="route('panel.web.planes')">Cancelar</x-panel.boton>
        <x-panel.boton tipo="submit" icono="fa-solid fa-check">{{ $esEdicion ? 'Guardar cambios' : 'Crear plan' }}</x-panel.boton>
    </div>
</form>
