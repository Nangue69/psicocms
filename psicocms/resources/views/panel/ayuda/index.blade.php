@extends('panel.layouts.app')

@section('titulo', 'Ayuda')

@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/ayuda.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset_v('js/panel/ayuda.js') }}" defer></script>
@endpush

@php
    $indice = [
        'empezar' => 'Para empezar',
        'citas' => 'Tus citas',
        'disponibilidad' => 'Tu disponibilidad',
        'pacientes' => 'Pacientes',
        'historias' => 'Historias clínicas',
        'documentos' => 'Documentos legales',
        'blog' => 'Blog',
        'faq' => 'Preguntas frecuentes',
        'web' => 'Tu web por dentro',
        'apariencia' => 'Apariencia del panel',
        'correo' => 'Avisos por correo',
        'cuenta' => 'Tu cuenta',
        'dudas' => 'Dudas frecuentes',
    ];
@endphp

@section('contenido')
    <x-panel.cabecera-pagina titulo="Ayuda"
        subtitulo="Cómo funciona tu panel, explicado sin tecnicismos. No hace falta que lo leas entero: busca lo que necesites." />

    <div class="ayuda">
        <nav class="ayuda__indice" aria-label="Secciones de la ayuda">
            <p class="ayuda__indice-titulo">En esta página</p>
            <ul>
                @foreach ($indice as $ancla => $titulo)
                    <li><a href="#{{ $ancla }}" data-ayuda-enlace>{{ $titulo }}</a></li>
                @endforeach
            </ul>
        </nav>

        <div class="ayuda__contenido">
            <section class="ayuda__bloque" id="empezar">
                <h2>Para empezar</h2>
                <p>
                    Esto es tu panel: desde aquí se gestiona todo lo que aparece en tu web y todo lo que
                    pasa con tus pacientes. Nadie más entra aquí: eres la única persona con acceso.
                </p>
                <p>
                    A la izquierda tienes el <strong>menú</strong>. Algunas entradas se despliegan al pulsarlas
                    y agrupan cosas parecidas. Arriba del todo, la <strong>barra superior</strong> tiene el
                    buscador, la apariencia, esta ayuda y tu foto.
                </p>
                <p class="ayuda__consejo">
                    <i class="fa-regular fa-lightbulb" aria-hidden="true"></i>
                    Ningún cambio se publica a medias: cuando algo se guarda, te sale un aviso verde arriba a
                    la derecha. Si no lo ves, no se ha guardado.
                </p>
            </section>

            <section class="ayuda__bloque" id="citas">
                <h2>Tus citas</h2>
                <p>
                    En <strong>Citas › Listado</strong> están todas, con filtros por fecha, modalidad y estado.
                    En <strong>Citas › Calendario</strong> las ves colocadas por días, como en una agenda: puedes
                    arrastrarlas para moverlas y pulsar un hueco libre para crear una nueva.
                </p>
                <p>
                    Cada cita pasa por varios estados: <strong>pendiente</strong> (recién reservada),
                    <strong>confirmada</strong>, <strong>completada</strong> (ya la habéis tenido),
                    <strong>cancelada</strong> o <strong>no asistió</strong>. Los estados no son obligatorios;
                    úsalos si te sirven para organizarte.
                </p>
                <p>
                    Al crear una cita a mano, escribe el nombre del paciente y espera un segundo: si ya lo
                    tienes, aparece debajo y al pulsarlo se rellenan sus datos. Si es nuevo, se crea su ficha
                    a la vez que la cita.
                </p>
            </section>

            <section class="ayuda__bloque" id="disponibilidad">
                <h2>Tu disponibilidad</h2>
                <p>
                    Es la pantalla que decide <strong>qué huecos pueden reservar tus pacientes</strong>. Se
                    configura por separado para las sesiones online y las presenciales, porque no tienen por
                    qué coincidir.
                </p>
                <ol>
                    <li>Di cuánto dura una sesión (por ejemplo, 50 minutos).</li>
                    <li>Si quieres un respiro entre sesiones, activa el descanso y pon los minutos.</li>
                    <li>Marca tu hora de entrada y tu hora de salida.</li>
                    <li>En la rejilla semanal, pulsa (o arrastra) sobre las horas que quieras ofrecer.</li>
                    <li>Guarda.</li>
                </ol>
                <p>
                    Con 50 minutos de sesión y 10 de descanso, tus huecos van de hora en hora: 09:00, 10:00,
                    11:00… Sin descanso, irían a las 09:00, 09:50, 10:40…
                </p>
                <p class="ayuda__consejo">
                    <i class="fa-regular fa-lightbulb" aria-hidden="true"></i>
                    Si cambias la duración o el descanso, tus huecos cambian de sitio: el panel te avisará
                    para que vuelvas a marcar la rejilla.
                </p>
                <p>
                    Debajo tienes dos cosas distintas. El <strong>modo vacaciones</strong> corta de golpe las
                    reservas nuevas (las citas ya agendadas siguen en pie). Los <strong>periodos de
                    vacaciones</strong> bloquean solo unos días concretos, que eliges por fechas.
                </p>
            </section>

            <section class="ayuda__bloque" id="pacientes">
                <h2>Pacientes</h2>
                <p>
                    Cada persona que reserva desde tu web entra aquí sola, con lo que haya escrito. También
                    puedes darla de alta a mano si te llamó por teléfono o te escribió por WhatsApp.
                </p>
                <p>
                    El <strong>teléfono es lo que identifica a cada paciente</strong>: da igual cómo lo
                    escribas (con espacios, con +34, con guiones), el sistema lo limpia y sabe que es la misma
                    persona. Por eso nunca se te duplican las fichas.
                </p>
                <p>
                    Dentro de una ficha tienes sus datos, sus citas, su historia y sus documentos.
                </p>
            </section>

            <section class="ayuda__bloque" id="historias">
                <h2>Historias clínicas</h2>
                <p>
                    Es el cuaderno de cada paciente. Después de cada sesión puedes escribir lo que quieras
                    recordar y adjuntar fotos o PDF escaneados de tus anotaciones.
                </p>
                <p>
                    Estos archivos son <strong>datos de salud</strong> y se guardan aparte del resto de la web,
                    en una carpeta a la que solo se llega con tu sesión iniciada. Si alguien copiase la
                    dirección de un adjunto y la abriese sin haber entrado, no vería nada.
                </p>
                <p class="ayuda__consejo">
                    <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
                    Borrar una anotación la elimina de verdad, con sus archivos. No hay papelera: piénsalo
                    antes de confirmar.
                </p>
            </section>

            <section class="ayuda__bloque" id="documentos">
                <h2>Documentos legales</h2>
                <p>
                    En <strong>Configuración › Documentos legales</strong> tienes la plantilla del
                    consentimiento de protección de datos. Puedes escribirla a tu manera y meter los
                    «huecos» que se rellenan solos con los datos del paciente (su nombre, su DNI, la fecha…).
                </p>
                <p>
                    Desde la ficha de cada paciente puedes descargar ese documento <strong>ya relleno en
                    PDF</strong>, listo para imprimir y firmar. Si algún dato falta, en su lugar aparece una
                    línea para escribirlo a mano.
                </p>
            </section>

            <section class="ayuda__bloque" id="blog">
                <h2>Blog</h2>
                <p>
                    Escribir artículos ayuda a que te encuentren en Google. Cada artículo tiene un título, un
                    resumen corto, el texto, una imagen y una categoría.
                </p>
                <p>
                    Puedes guardarlo como <strong>borrador</strong> (solo lo ves tú) y publicarlo cuando esté
                    listo. También puedes programarlo poniendo una fecha futura.
                </p>
                <p>
                    El editor de texto funciona como un procesador de textos normal: negrita, listas, enlaces
                    e imágenes.
                </p>
            </section>

            <section class="ayuda__bloque" id="faq">
                <h2>Preguntas frecuentes</h2>
                <p>
                    Las dudas que te repiten siempre («¿cuánto dura una sesión?», «¿atiendes online?»), puestas
                    en tu web para responderlas antes de que te escriban. Se ordenan arrastrándolas y puedes
                    ocultar una sin borrarla.
                </p>
            </section>

            <section class="ayuda__bloque" id="web">
                <h2>Tu web por dentro</h2>
                <p>El menú <strong>Gestión web</strong> controla todo lo que se ve fuera:</p>
                <ul>
                    <li><strong>Información pública</strong>: tu nombre, tu eslogan, tus datos de contacto y tu «sobre mí».</li>
                    <li><strong>Servicios, Especialidades y Planes</strong>: lo que ofreces y a qué precio.</li>
                    <li><strong>Frases públicas</strong>: los títulos y botones que trae el diseño, por si quieres decirlo con tus palabras.</li>
                    <li><strong>Imágenes</strong>: las fotos de la web. Las que no cambies se quedan con una imagen de ejemplo.</li>
                    <li><strong>Temas</strong>: el aspecto de tu web. Hay cinco y puedes verlos antes de decidir.</li>
                    <li><strong>Redes sociales</strong>: los enlaces que aparecen en el pie.</li>
                </ul>
                <p>
                    En <strong>Configuración › Secciones activas</strong> apagas partes enteras (el blog, las
                    reservas, los precios…). Apagar no borra nada: lo que escribiste sigue aquí esperando.
                </p>
            </section>

            <section class="ayuda__bloque" id="apariencia">
                <h2>Apariencia del panel</h2>
                <p>
                    El botón del círculo medio relleno, arriba a la derecha, abre la ventana donde eliges entre
                    <strong>claro y oscuro</strong> y el <strong>color principal</strong> entre ocho tonos. Es
                    solo para ti: no cambia nada de tu web. Se guarda en tu cuenta, así que lo verás igual en
                    el ordenador y en el móvil.
                </p>
            </section>

            <section class="ayuda__bloque" id="correo">
                <h2>Avisos por correo</h2>
                <p>
                    En <strong>Configuración › Email y notificaciones</strong> puedes pedir que te llegue un
                    correo cada vez que alguien reserve. Hace falta una <strong>contraseña de aplicación</strong>
                    de Google: allí mismo tienes el paso a paso y un botón para enviarte una prueba.
                </p>
                <p>
                    Si no lo configuras, no pasa nada: las reservas se siguen guardando en tu panel igual.
                </p>
            </section>

            <section class="ayuda__bloque" id="cuenta">
                <h2>Tu cuenta</h2>
                <p>
                    Pulsa tu nombre arriba a la derecha y entra en <strong>Mi perfil</strong>. Ahí cambias tu
                    nombre, tu email y teléfono privados, tu foto y tu contraseña.
                </p>
                <p>
                    Para entrar al panel necesitas <strong>tres datos</strong>: email, teléfono y contraseña.
                    Si cambias el email o el teléfono, recuerda que a partir de entonces entras con los nuevos.
                </p>
            </section>

            <section class="ayuda__bloque" id="dudas">
                <h2>Dudas frecuentes</h2>

                <details class="duda">
                    <summary>He borrado algo sin querer, ¿se puede recuperar?</summary>
                    <p>
                        Los pacientes y las citas no se borran del todo: quedan ocultos y se pueden recuperar.
                        Las anotaciones de sesión y sus archivos sí se borran de verdad, igual que las
                        imágenes que sustituyes.
                    </p>
                </details>

                <details class="duda">
                    <summary>He cambiado algo y no lo veo en mi web</summary>
                    <p>
                        Recarga la página de tu web (F5). Si sigue igual, comprueba en
                        <strong>Secciones activas</strong> que esa parte esté encendida y que el contenido no
                        esté marcado como oculto o en borrador.
                    </p>
                </details>

                <details class="duda">
                    <summary>Dos pacientes quieren la misma hora</summary>
                    <p>
                        No puede pasar: en cuanto alguien reserva un hueco, deja de ofrecerse. Si dos personas
                        lo intentan a la vez, solo se queda con él la primera y la otra ve un aviso.
                    </p>
                </details>

                <details class="duda">
                    <summary>¿Puedo dejar de recibir citas unos días?</summary>
                    <p>
                        Sí, de dos maneras: el <strong>modo vacaciones</strong> lo para todo hasta que lo
                        vuelvas a apagar, y los <strong>periodos de vacaciones</strong> bloquean solo unas
                        fechas concretas.
                    </p>
                </details>

                <details class="duda">
                    <summary>¿Alguien más puede ver las historias de mis pacientes?</summary>
                    <p>
                        No. Todo el panel exige iniciar sesión con tus tres datos, y los archivos de las
                        historias se guardan fuera de la parte pública de la web.
                    </p>
                </details>
            </section>
        </div>
    </div>
@endsection
