@if ($faqs->isNotEmpty())
    <section class="seccion faq" id="faq">
        <div class="contenedor faq__interior">
            <header class="seccion__cabecera seccion__cabecera--izquierda">
                <p class="subtitulo">{{ $ajustes['frase_faq_subtitulo'] ?? 'Resolvemos tus dudas' }}</p>
                <h2 class="titulo">{{ $ajustes['frase_faq_titulo'] ?? 'Preguntas frecuentes' }}</h2>

                @if ($contacto['whatsapp_enlace'])
                    <p class="faq__ayuda">
                        ¿Tienes otra duda?
                        <a href="{{ $contacto['whatsapp_enlace'] }}" target="_blank" rel="noopener">Pregúntame por WhatsApp</a>.
                    </p>
                @endif
            </header>

            <div class="faq__lista">
                @foreach ($faqs as $indice => $faq)
                    <details class="faq__item" @if ($indice === 0) open @endif>
                        <summary class="faq__pregunta">
                            {{ $faq->pregunta }}
                            <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                        </summary>
                        <div class="faq__respuesta texto-rico">{!! $faq->respuesta !!}</div>
                    </details>
                @endforeach
            </div>
        </div>
    </section>
@endif
