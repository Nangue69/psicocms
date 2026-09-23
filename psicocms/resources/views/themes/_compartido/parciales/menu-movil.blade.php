<div class="menu-movil" id="menu-movil" data-menu-movil hidden>
    <div class="menu-movil__velo" data-cerrar-menu></div>

    <nav class="menu-movil__panel" aria-label="Menú">
        <div class="menu-movil__cabecera">
            <span class="marca__nombre">{{ $nombre }}</span>
            <button type="button" class="menu-movil__cerrar" data-cerrar-menu>
                <span class="solo-lectores">Cerrar el menú</span>
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>
        </div>

        <ul class="menu-movil__lista">
            @foreach ($navegacion as $seccion => $texto)
                <li><a href="{{ $web->enlace($seccion, $modo) }}">{{ $texto }}</a></li>
            @endforeach
        </ul>

        <div class="menu-movil__acciones">
            @if (in_array('reservas', $secciones, true))
                <a class="boton boton--primario boton--bloque" href="{{ $web->enlace('reservas', $modo) }}">
                    {{ $ajustes['frase_boton_pedir_cita'] ?? 'Pedir cita' }}
                </a>
            @endif
            @if ($contacto['telefono'])
                <a class="boton boton--contorno boton--bloque" href="{{ $contacto['telefono_enlace'] }}">
                    <i class="fa-solid fa-phone" aria-hidden="true"></i> {{ $contacto['telefono'] }}
                </a>
            @endif
        </div>
    </nav>
</div>
