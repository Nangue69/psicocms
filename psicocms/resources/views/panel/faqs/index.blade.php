@extends('panel.layouts.app')

@section('titulo', 'Preguntas frecuentes')

@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/faqs.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset_v('js/panel/ordenable.js') }}" defer></script>
    <script src="{{ asset_v('js/panel/faqs.js') }}" defer></script>
@endpush

@php $activas = $faqs->where('activa', true); @endphp

@section('contenido')
    <x-panel.cabecera-pagina titulo="Preguntas frecuentes"
        subtitulo="Las dudas que más te preguntan, resueltas de antemano en tu web.">
        <x-slot:acciones>
            <x-panel.boton :href="route('panel.faqs.crear')" icono="fa-solid fa-plus">Nueva pregunta</x-panel.boton>
        </x-slot:acciones>
    </x-panel.cabecera-pagina>

    <div class="faqs">
        <x-panel.tarjeta titulo="Tus preguntas" icono="fa-regular fa-circle-question" sin-relleno
            subtitulo="Arrastra desde el asa o usa las flechas para cambiar el orden en que salen en tu web.">
            <x-slot:acciones>
                <span class="faqs__totales">{{ $totales['activas'] }} de {{ $totales['total'] }} visibles</span>
            </x-slot:acciones>

            <div class="faqs__barra">
                <x-panel.filtros :limpiar="route('panel.faqs')">
                    <x-panel.campo name="q" :valor="$q" icono="fa-solid fa-magnifying-glass"
                        placeholder="Buscar en preguntas y respuestas…" aria-label="Buscar preguntas" />
                </x-panel.filtros>
            </div>

            @if ($faqs->isEmpty())
                @if ($q)
                    <x-panel.estado-vacio icono="fa-solid fa-magnifying-glass" titulo="No hay preguntas con esa búsqueda"
                        texto="Prueba con otras palabras.">
                        <x-panel.boton variante="fantasma" :href="route('panel.faqs')">Quitar la búsqueda</x-panel.boton>
                    </x-panel.estado-vacio>
                @else
                    <x-panel.estado-vacio icono="fa-regular fa-circle-question" titulo="Todavía no tienes preguntas"
                        texto="Escribe las dudas que te repiten al llamar: cuánto dura una sesión, cómo funciona lo online, qué pasa si no puedes ir…">
                        <x-panel.boton :href="route('panel.faqs.crear')" icono="fa-solid fa-plus">Escribir la primera</x-panel.boton>
                    </x-panel.estado-vacio>
                @endif
            @else
                <ol class="faqs__lista" data-lista-ordenable data-url-orden="{{ route('panel.api.faqs.orden') }}">
                    @foreach ($faqs as $faq)
                        <li @class(['faq', 'faq--oculta' => ! $faq->activa]) data-orden-id="{{ $faq->id }}" draggable="true">
                            <span class="faq__asa" aria-hidden="true" title="Arrastra para ordenar">
                                <i class="fa-solid fa-grip-vertical"></i>
                            </span>

                            <span class="faq__textos">
                                <span class="faq__pregunta">{{ $faq->pregunta }}</span>
                                <span class="tabla__secundario faq__respuesta">
                                    {{ \Illuminate\Support\Str::limit(\App\Support\HtmlSeguro::texto($faq->respuesta), 110) }}
                                </span>
                            </span>

                            <label class="interruptor interruptor--compacto" title="Mostrar en la web">
                                <input type="checkbox" class="interruptor__entrada" role="switch" @checked($faq->activa)
                                       data-activa="{{ route('panel.api.faqs.activa', $faq) }}"
                                       data-pregunta="{{ $faq->pregunta }}">
                                <span class="interruptor__pista" aria-hidden="true"></span>
                                <span class="solo-lectores">Mostrar «{{ $faq->pregunta }}» en la web</span>
                            </label>

                            <span class="faq__acciones">
                                <x-panel.boton variante="texto" solo-icono icono="fa-solid fa-arrow-up" data-mover="arriba"
                                    aria-label="Subir «{{ $faq->pregunta }}»" title="Subir" />
                                <x-panel.boton variante="texto" solo-icono icono="fa-solid fa-arrow-down" data-mover="abajo"
                                    aria-label="Bajar «{{ $faq->pregunta }}»" title="Bajar" />
                                <x-panel.boton variante="texto" solo-icono icono="fa-solid fa-pen" :href="route('panel.faqs.editar', $faq)"
                                    aria-label="Editar «{{ $faq->pregunta }}»" title="Editar" />
                                <form method="POST" action="{{ route('panel.faqs.eliminar', $faq) }}"
                                      data-confirmar="¿Seguro que quieres eliminar la pregunta «{{ $faq->pregunta }}»?"
                                      data-confirmar-titulo="Eliminar pregunta" data-confirmar-boton="Sí, eliminar">
                                    @csrf
                                    @method('DELETE')
                                    <x-panel.boton tipo="submit" variante="texto" solo-icono icono="fa-solid fa-trash-can"
                                        aria-label="Eliminar «{{ $faq->pregunta }}»" title="Eliminar" />
                                </form>
                            </span>
                        </li>
                    @endforeach
                </ol>
            @endif
        </x-panel.tarjeta>

        <x-panel.tarjeta titulo="Así se verán en tu web" icono="fa-regular fa-eye" class="faqs__previa"
            subtitulo="Solo salen las que tengas visibles, en este mismo orden.">
            @if ($activas->isEmpty())
                <x-panel.estado-vacio icono="fa-regular fa-eye-slash" titulo="Ninguna pregunta visible"
                    texto="Activa alguna con su interruptor para que aparezca en tu web." />
            @else
                <div class="acordeon">
                    @foreach ($activas as $faq)
                        <details class="acordeon__item">
                            <summary class="acordeon__pregunta">
                                {{ $faq->pregunta }}
                                <i class="fa-solid fa-chevron-down acordeon__flecha" aria-hidden="true"></i>
                            </summary>
                            <div class="acordeon__respuesta contenido-html">{!! $faq->respuesta !!}</div>
                        </details>
                    @endforeach
                </div>
            @endif
        </x-panel.tarjeta>
    </div>
@endsection
