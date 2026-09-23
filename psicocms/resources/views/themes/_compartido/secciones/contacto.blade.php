<section class="seccion contacto" id="contacto">
    <div class="contenedor contacto__interior">
        <div class="contacto__texto">
            <p class="subtitulo">Hablemos</p>
            <h2 class="titulo">Estoy a un mensaje de distancia</h2>
            <p class="texto-rico">
                Escríbeme y te cuento cómo trabajo, resolvemos tus dudas y, si lo ves claro, buscamos un hueco.
            </p>

            <ul class="contacto__vias">
                @if ($contacto['telefono'])
                    <li>
                        <a href="{{ $contacto['telefono_enlace'] }}">
                            <span class="contacto__icono"><i class="fa-solid fa-phone" aria-hidden="true"></i></span>
                            <span><strong>Llamar</strong>{{ $contacto['telefono'] }}</span>
                        </a>
                    </li>
                @endif

                @if ($contacto['whatsapp_enlace'])
                    <li>
                        <a href="{{ $contacto['whatsapp_enlace'] }}" target="_blank" rel="noopener">
                            <span class="contacto__icono"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i></span>
                            <span><strong>WhatsApp</strong>Respondo en cuanto puedo</span>
                        </a>
                    </li>
                @endif

                @if ($contacto['email'])
                    <li>
                        <a href="{{ $contacto['email_enlace'] }}">
                            <span class="contacto__icono"><i class="fa-regular fa-envelope" aria-hidden="true"></i></span>
                            <span><strong>Email</strong>{{ $contacto['email'] }}</span>
                        </a>
                    </li>
                @endif

                @if ($contacto['direccion'])
                    <li>
                        <span class="contacto__dato">
                            <span class="contacto__icono"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span>
                            <span><strong>Consulta</strong>{{ trim($contacto['direccion'].', '.$contacto['ciudad'], ', ') }}</span>
                        </span>
                    </li>
                @endif
            </ul>
        </div>

        <div class="contacto__imagen">
            @if ($web->imagen('contacto_foto'))
                <img src="{{ $web->imagen('contacto_foto') }}" alt="{{ $web->alt('contacto_foto', 'Consulta de '.$nombre) }}"
                     width="520" height="560" loading="lazy">
            @endif
        </div>
    </div>
</section>
