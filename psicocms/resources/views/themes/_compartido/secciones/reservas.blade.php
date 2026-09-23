{{-- El formulario de reservas se construye en la FASE 17; aqui va su llamada y los datos de contacto. --}}
<section class="seccion reservas" id="reservas">
    <div class="contenedor reservas__interior">
        <div class="reservas__texto">
            <p class="subtitulo">Pide tu cita</p>
            <h2 class="titulo">Reserva el día y la hora que mejor te vengan</h2>
            <p class="texto-rico">
                Elige si prefieres vernos por videollamada o en consulta y quédate con el hueco que te encaje.
                Recibirás la confirmación al momento.
            </p>

            <div class="reservas__acciones">
                <a class="boton boton--primario boton--grande" href="{{ $web->enlace('reservas', $modo) }}">
                    {{ $ajustes['frase_boton_pedir_cita'] ?? 'Pedir cita' }}
                </a>

                @if ($contacto['telefono_enlace'])
                    <a class="boton boton--contorno boton--grande" href="{{ $contacto['telefono_enlace'] }}">
                        <i class="fa-solid fa-phone" aria-hidden="true"></i> {{ $contacto['telefono'] }}
                    </a>
                @endif
            </div>
        </div>

        <div class="reservas__datos">
            <h3 class="reservas__titulo">¿Dónde estamos?</h3>

            <ul class="reservas__lista">
                @if ($contacto['direccion'])
                    <li>
                        <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                        <span>{{ trim($contacto['direccion'].', '.$contacto['codigo_postal'].' '.$contacto['ciudad'], ', ') }}</span>
                    </li>
                @endif
                @if ($contacto['horario'])
                    <li><i class="fa-regular fa-clock" aria-hidden="true"></i> <span>{{ $contacto['horario'] }}</span></li>
                @endif
                @if ($contacto['email'])
                    <li><i class="fa-regular fa-envelope" aria-hidden="true"></i> <a href="{{ $contacto['email_enlace'] }}">{{ $contacto['email'] }}</a></li>
                @endif
            </ul>

            @if ($contacto['mapa_url'])
                <a class="enlace-flecha" href="{{ $contacto['mapa_url'] }}" target="_blank" rel="noopener">
                    Ver en el mapa <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
            @endif
        </div>
    </div>
</section>
