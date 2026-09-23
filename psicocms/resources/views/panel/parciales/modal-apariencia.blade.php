@php
    use App\Support\AparienciaPanel;
@endphp

<x-panel.modal id="modal-apariencia" titulo="Apariencia del panel" icono="fa-solid fa-circle-half-stroke">
    <form method="POST" action="{{ route('panel.apariencia.guardar') }}" class="apariencia" data-apariencia>
        @csrf

        <fieldset class="apariencia__grupo">
            <legend class="apariencia__titulo">¿Claro u oscuro?</legend>

            <div class="apariencia__temas">
                @foreach (AparienciaPanel::TEMAS as $clave => $tema)
                    <label class="tema-panel" data-vista-tema="{{ $clave }}">
                        <input type="radio" class="solo-lectores" name="tema" value="{{ $clave }}"
                               @checked($temaPanel === $clave) data-opcion-tema>

                        <span class="tema-panel__muestra" aria-hidden="true">
                            <span class="tema-panel__menu"></span>
                            <span class="tema-panel__cuerpo">
                                <span class="tema-panel__barra"></span>
                                <span class="tema-panel__tarjeta"></span>
                                <span class="tema-panel__tarjeta"></span>
                            </span>
                        </span>

                        <span class="tema-panel__nombre">
                            <i class="fa-{{ $clave === 'claro' ? 'regular fa-sun' : 'solid fa-moon' }}" aria-hidden="true"></i>
                            {{ $tema['nombre'] }}
                        </span>
                        <span class="tema-panel__descripcion">{{ $tema['descripcion'] }}</span>
                    </label>
                @endforeach
            </div>
        </fieldset>

        <fieldset class="apariencia__grupo">
            <legend class="apariencia__titulo">Color principal</legend>
            <p class="apariencia__ayuda">Se aplica a los botones, los enlaces y lo que esté seleccionado.</p>

            <div class="apariencia__colores">
                @foreach (AparienciaPanel::COLORES as $clave => $color)
                    {{-- El tono de cada muestra es un dato del catalogo, por eso va en linea --}}
                    <label class="color-panel" style="--muestra: {{ $color['muestra'] }}" title="{{ $color['nombre'] }}">
                        <input type="radio" class="solo-lectores" name="color" value="{{ $clave }}"
                               @checked($colorPanel === $clave) data-opcion-color>
                        <span class="color-panel__circulo" aria-hidden="true">
                            <i class="fa-solid fa-check" aria-hidden="true"></i>
                        </span>
                        <span class="color-panel__nombre">{{ $color['nombre'] }}</span>
                    </label>
                @endforeach
            </div>
        </fieldset>

        <p class="apariencia__nota">
            <i class="fa-regular fa-circle-check" aria-hidden="true"></i>
            Tu elección se guarda en tu cuenta: la verás igual aunque cierres sesión o cambies de navegador.
        </p>
    </form>

    <x-slot:pie>
        <x-panel.boton variante="fantasma" data-cerrar-modal>Cerrar</x-panel.boton>
    </x-slot:pie>
</x-panel.modal>
