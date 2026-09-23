<section class="seccion cta">
    <div class="contenedor cta__interior">
        <h2 class="cta__titulo">
            {{ $ajustes['frase_cta_titulo'] ?? 'Abramos juntas la historia de tu corazón, te escucharé' }}
        </h2>

        <div class="cta__acciones">
            @php $accion = $web->accionPrincipal($modo, $ajustes['frase_cta_boton'] ?? 'Pedir una cita'); @endphp

            @if ($accion)
                <a class="boton boton--claro boton--grande" href="{{ $accion['url'] }}"
                   @if ($accion['externo']) target="_blank" rel="noopener" @endif>
                    @if ($accion['icono'])<i class="{{ $accion['icono'] }}" aria-hidden="true"></i>@endif
                    {{ $accion['texto'] }}
                </a>
            @endif

            @if ($contacto['telefono_enlace'] && ($accion['url'] ?? null) !== $contacto['telefono_enlace'])
                <a class="boton boton--contorno-claro boton--grande" href="{{ $contacto['telefono_enlace'] }}">
                    <i class="fa-solid fa-phone" aria-hidden="true"></i> {{ $contacto['telefono'] }}
                </a>
            @endif
        </div>
    </div>
</section>
