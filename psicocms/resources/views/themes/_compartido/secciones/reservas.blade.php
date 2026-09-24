@inject('disponibilidad', 'App\Services\DisponibilidadService')

@php
    $modalidades = collect([
        'online' => ['nombre' => 'Sesión online', 'icono' => 'fa-solid fa-video',
            'texto' => 'Por videollamada, desde donde estés.'],
        'presencial' => ['nombre' => 'En consulta', 'icono' => 'fa-solid fa-couch',
            'texto' => 'Nos vemos en persona en la consulta.'],
    ])->filter(fn ($datos, $clave) => $disponibilidad->tieneHorarios($clave));
@endphp

<section class="seccion reservas" id="reservas">
    <div class="contenedor reservas__interior">
        <div class="reservas__texto">
            <p class="subtitulo">{{ $ajustes['frase_boton_pedir_cita'] ?? 'Pide tu cita' }}</p>
            <h2 class="titulo">Reserva el día y la hora que mejor te vengan</h2>

            @if ($modalidades->isEmpty())
                <p class="texto-rico">
                    Ahora mismo no hay horarios abiertos para reservar por internet.
                    Escríbeme o llámame y buscamos un hueco.
                </p>

                <div class="reservas__acciones">
                    @if ($contacto['telefono_enlace'])
                        <a class="boton boton--primario boton--grande" href="{{ $contacto['telefono_enlace'] }}">
                            <i class="fa-solid fa-phone" aria-hidden="true"></i> {{ $contacto['telefono'] }}
                        </a>
                    @endif
                    @if ($contacto['whatsapp_enlace'])
                        <a class="boton boton--contorno boton--grande" href="{{ $contacto['whatsapp_enlace'] }}"
                           target="_blank" rel="noopener">
                            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp
                        </a>
                    @endif
                </div>
            @else
                <p class="texto-rico">
                    Elige cómo prefieres la sesión, el día y la hora. Te confirmo la cita en cuanto la reciba.
                </p>

                <form class="reserva" method="POST" action="{{ route('publico.reservar') }}" data-reserva novalidate>
                    @csrf

                    <ol class="reserva__pasos">
                        {{-- Paso 1 --}}
                        <li class="paso" data-paso="1">
                            <h3 class="paso__titulo"><span class="paso__numero">1</span> ¿Cómo prefieres la sesión?</h3>

                            <div class="modalidades">
                                @foreach ($modalidades as $clave => $datos)
                                    <label class="modalidad">
                                        <input type="radio" class="solo-lectores" name="modalidad"
                                               value="{{ $clave }}" data-modalidad>
                                        <span class="modalidad__icono" aria-hidden="true"><i class="{{ $datos['icono'] }}"></i></span>
                                        <span class="modalidad__nombre">{{ $datos['nombre'] }}</span>
                                        <span class="modalidad__texto">{{ $datos['texto'] }}</span>
                                        <span class="modalidad__duracion">{{ $disponibilidad->duracion($clave) }} min</span>
                                    </label>
                                @endforeach
                            </div>
                        </li>

                        {{-- Paso 2 --}}
                        <li class="paso paso--bloqueado" data-paso="2" data-bloqueado>
                            <h3 class="paso__titulo"><span class="paso__numero">2</span> ¿Qué día y a qué hora?</h3>

                            <div class="calendario" data-calendario>
                                <div class="calendario__barra">
                                    <button type="button" class="calendario__mover" data-mes-anterior>
                                        <span class="solo-lectores">Mes anterior</span>
                                        <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                                    </button>
                                    <p class="calendario__mes" data-mes-actual aria-live="polite">&nbsp;</p>
                                    <button type="button" class="calendario__mover" data-mes-siguiente>
                                        <span class="solo-lectores">Mes siguiente</span>
                                        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                                    </button>
                                </div>

                                <div class="calendario__semana" aria-hidden="true">
                                    @foreach (['L', 'M', 'X', 'J', 'V', 'S', 'D'] as $dia)
                                        <span>{{ $dia }}</span>
                                    @endforeach
                                </div>

                                <div class="calendario__dias" data-dias role="group" aria-label="Elige el día"></div>
                            </div>

                            <div class="horas" data-horas hidden>
                                <p class="horas__titulo" data-horas-titulo></p>
                                <div class="horas__lista" data-horas-lista role="group" aria-label="Elige la hora"></div>
                            </div>

                            <input type="hidden" name="fecha" data-campo-fecha>
                            <input type="hidden" name="hora" data-campo-hora>
                        </li>

                        {{-- Paso 3 --}}
                        <li class="paso paso--bloqueado" data-paso="3" data-bloqueado>
                            <h3 class="paso__titulo"><span class="paso__numero">3</span> Tus datos</h3>

                            <div class="reserva__campos">
                                <p class="campo-web">
                                    <label for="reserva-nombre">Tu nombre <span aria-hidden="true">*</span></label>
                                    <input type="text" id="reserva-nombre" name="nombre" maxlength="120"
                                           autocomplete="name" required>
                                    <span class="campo-web__error" data-error="nombre" hidden></span>
                                </p>

                                <p class="campo-web">
                                    <label for="reserva-telefono">Tu teléfono <span aria-hidden="true">*</span></label>
                                    <input type="tel" id="reserva-telefono" name="telefono" maxlength="20"
                                           inputmode="numeric" autocomplete="tel" required>
                                    <span class="campo-web__ayuda">Solo números. Lo uso para confirmarte la cita.</span>
                                    <span class="campo-web__error" data-error="telefono" hidden></span>
                                </p>

                                <p class="campo-web campo-web--ancho">
                                    <label for="reserva-motivo">¿Qué te trae por aquí? (opcional)</label>
                                    <textarea id="reserva-motivo" name="motivo" rows="3" maxlength="500"></textarea>
                                    <span class="campo-web__error" data-error="motivo" hidden></span>
                                </p>

                                {{-- Señuelo antispam: queda oculto y las personas nunca lo rellenan --}}
                                <p class="senuelo" aria-hidden="true">
                                    <label for="apellido-segundo">No rellenes este campo</label>
                                    <input type="text" id="apellido-segundo" name="apellido_segundo" tabindex="-1" autocomplete="off">
                                </p>

                                <p class="campo-web campo-web--ancho">
                                    <label class="privacidad">
                                        <input type="checkbox" name="privacidad" value="1" required>
                                        <span>
                                            Acepto que se guarden mis datos para gestionar esta cita.
                                            <button type="button" class="enlace-boton" data-abrir-privacidad>Ver cómo se tratan</button>
                                        </span>
                                    </label>
                                    <span class="campo-web__error" data-error="privacidad" hidden></span>
                                </p>
                            </div>

                            <p class="reserva__resumen" data-resumen hidden></p>

                            <p class="reserva__aviso" data-error-general hidden role="alert"></p>

                            <button type="submit" class="boton boton--primario boton--grande" data-enviar>
                                <span data-enviar-texto>Confirmar la cita</span>
                            </button>
                        </li>
                    </ol>
                </form>
            @endif
        </div>

        <aside class="reservas__datos">
            @if ($web->imagen('reservas_foto'))
                <img class="reservas__foto" src="{{ $web->imagen('reservas_foto') }}"
                     alt="{{ $web->alt('reservas_foto', 'Consulta de '.$nombre) }}"
                     width="560" height="420" loading="lazy">
            @endif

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
                @if ($contacto['telefono'])
                    <li>
                        <i class="fa-solid fa-phone" aria-hidden="true"></i>
                        <a href="{{ $contacto['telefono_enlace'] }}">{{ $contacto['telefono'] }}</a>
                    </li>
                @endif
                @if ($contacto['email'])
                    <li>
                        <i class="fa-regular fa-envelope" aria-hidden="true"></i>
                        <a href="{{ $contacto['email_enlace'] }}">{{ $contacto['email'] }}</a>
                    </li>
                @endif
            </ul>

            @if ($web->seccionActiva('mapa') && $contacto['direccion'])
                <div class="reservas__mapa">
                    <iframe title="Mapa de la consulta" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                            src="https://www.google.com/maps?output=embed&q={{ urlencode(trim($contacto['direccion'].', '.$contacto['codigo_postal'].' '.$contacto['ciudad'], ', ')) }}"></iframe>
                </div>
            @endif

            @if ($contacto['mapa_url'])
                <a class="enlace-flecha" href="{{ $contacto['mapa_url'] }}" target="_blank" rel="noopener">
                    Cómo llegar <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
            @endif
        </aside>
    </div>

    @include('themes._compartido.parciales.modal-reserva')
</section>
