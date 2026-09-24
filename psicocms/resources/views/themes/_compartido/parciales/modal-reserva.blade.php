{{-- Ventanas de la reserva: la confirmacion y el detalle de que se hace con los datos --}}

<div class="ventana" id="ventana-cita" data-ventana hidden role="dialog" aria-modal="true"
     aria-labelledby="ventana-cita-titulo">
    <div class="ventana__fondo" data-cerrar-ventana></div>

    <div class="ventana__caja">
        <button type="button" class="ventana__cerrar" data-cerrar-ventana>
            <span class="solo-lectores">Cerrar</span>
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>

        <span class="ventana__marca" aria-hidden="true"><i class="fa-solid fa-check"></i></span>

        <h2 class="ventana__titulo" id="ventana-cita-titulo">¡Cita reservada!</h2>

        <p class="ventana__texto">
            Te he apuntado. Recibirás la confirmación por teléfono; si necesitas cambiarla, avísame.
        </p>

        <ul class="ventana__resumen" data-cita-resumen></ul>

        <div class="ventana__acciones">
            <a class="boton boton--primario" data-cita-google href="#" target="_blank" rel="noopener">
                <i class="fa-regular fa-calendar-plus" aria-hidden="true"></i> Añadir a Google Calendar
            </a>

            <a class="boton boton--contorno" data-cita-ics href="#">
                <i class="fa-solid fa-download" aria-hidden="true"></i> Descargar para mi calendario
            </a>
        </div>

        <button type="button" class="ventana__hecho boton boton--texto" data-cerrar-ventana>Hecho</button>
    </div>
</div>

<div class="ventana" id="ventana-privacidad" data-ventana hidden role="dialog" aria-modal="true"
     aria-labelledby="ventana-privacidad-titulo">
    <div class="ventana__fondo" data-cerrar-ventana></div>

    <div class="ventana__caja ventana__caja--texto">
        <button type="button" class="ventana__cerrar" data-cerrar-ventana>
            <span class="solo-lectores">Cerrar</span>
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>

        <h2 class="ventana__titulo" id="ventana-privacidad-titulo">Qué hago con tus datos</h2>

        <div class="ventana__cuerpo texto-rico">
            @php
                $colegiada = ! empty($ajustes['numero_colegiado']) ? ', nº de colegiada '.$ajustes['numero_colegiado'] : '';
            @endphp

            <p><strong>Quién los trata:</strong> {{ $nombre.$colegiada }}.</p>
            <p>
                <strong>Para qué:</strong> únicamente para gestionar tu cita y poder ponerme en contacto
                contigo si hay algún cambio.
            </p>
            <p>
                <strong>Qué guardo:</strong> tu nombre, tu teléfono y, si lo escribes, el motivo de la
                consulta. Nada más, y no se cede a terceros.
            </p>
            <p>
                <strong>Tus derechos:</strong> puedes pedirme en cualquier momento que te enseñe, corrija o
                borre tus datos.
                @if ($contacto['email'])
                    Escríbeme a <a href="{{ $contacto['email_enlace'] }}">{{ $contacto['email'] }}</a> y lo resolvemos.
                @endif
            </p>
            <p>
                Si llegamos a empezar terapia, antes firmaremos el consentimiento informado, donde se explica
                todo esto con más detalle.
            </p>
        </div>

        <button type="button" class="boton boton--primario" data-cerrar-ventana>Entendido</button>
    </div>
</div>
