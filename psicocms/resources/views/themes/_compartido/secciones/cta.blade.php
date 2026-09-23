<section class="seccion cta">
    <div class="contenedor cta__interior">
        <h2 class="cta__titulo">
            {{ $ajustes['frase_cta_titulo'] ?? 'Abramos juntas la historia de tu corazón, te escucharé' }}
        </h2>

        <div class="cta__acciones">
            @if (in_array('reservas', $secciones, true))
                <a class="boton boton--claro boton--grande" href="{{ $web->enlace('reservas', $modo) }}">
                    {{ $ajustes['frase_cta_boton'] ?? 'Pedir una cita' }}
                </a>
            @endif

            @if ($contacto['telefono_enlace'])
                <a class="boton boton--contorno-claro boton--grande" href="{{ $contacto['telefono_enlace'] }}">
                    <i class="fa-solid fa-phone" aria-hidden="true"></i> {{ $contacto['telefono'] }}
                </a>
            @endif
        </div>
    </div>
</section>
