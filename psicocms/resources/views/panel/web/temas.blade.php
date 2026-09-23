@extends('panel.layouts.app')

@section('titulo', 'Temas visuales')

@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/temas.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset_v('js/panel/temas.js') }}" defer></script>
@endpush

@php
    $modos = ['landing' => 'Una sola página', 'multipagina' => 'Varias páginas'];
@endphp

@section('contenido')
    <x-panel.cabecera-pagina titulo="Temas visuales"
        subtitulo="Elige el aspecto de tu web. Puedes verla antes con tus propios datos y cambiar de tema cuando quieras.">
        <x-slot:acciones>
            <x-panel.boton variante="fantasma" href="{{ url('/') }}" target="_blank" rel="noopener"
                icono="fa-solid fa-arrow-up-right-from-square">Ver mi web</x-panel.boton>
        </x-slot:acciones>
    </x-panel.cabecera-pagina>

    <x-panel.aviso tipo="info" titulo="Cómo funciona" class="temas__aviso">
        El <strong>tema</strong> es la apariencia: colores, formas y tipografía. El <strong>modo</strong> decide si
        toda tu web es una sola página larga con secciones, o si cada sección tiene su propia dirección.
        Tus textos, fotos, servicios y precios son siempre los mismos: solo cambia cómo se ven.
    </x-panel.aviso>

    <div class="temas">
        @foreach ($temas as $clave => $tema)
            @php $esActivo = $clave === $activo; @endphp

            <article @class(['tema', 'tema--activo' => $esActivo]) data-tema="{{ $clave }}">
                <div class="tema__previa">
                    <img src="{{ app(App\Services\TemaService::class)->urlPrevisualizacion($clave) }}"
                         alt="Aspecto del tema {{ $tema['nombre'] }}" loading="lazy">

                    @if ($esActivo)
                        <span class="tema__activo"><i class="fa-solid fa-check" aria-hidden="true"></i> Activo</span>
                    @endif
                </div>

                <div class="tema__cuerpo">
                    <header class="tema__cabecera">
                        <h2 class="tema__nombre">{{ $tema['nombre'] }}</h2>

                        @if ($tema['paleta'])
                            <ul class="tema__paleta" aria-label="Colores del tema">
                                @foreach ($tema['paleta'] as $nombreColor => $color)
                                    <li class="tema__color" title="{{ ucfirst($nombreColor) }}"
                                        style="--color: {{ $color }}"></li>
                                @endforeach
                            </ul>
                        @endif
                    </header>

                    <p class="tema__descripcion">{{ $tema['descripcion'] }}</p>

                    <form method="POST" action="{{ route('panel.web.temas.activar') }}" class="tema__formulario"
                          data-confirmar="¿Quieres activar el tema «{{ $tema['nombre'] }}»? Tu web cambiará de aspecto al momento."
                          data-confirmar-titulo="Activar tema" data-confirmar-boton="Sí, activar">
                        @csrf
                        <input type="hidden" name="tema" value="{{ $clave }}">

                        <div class="tema__modo">
                            <span class="campo__etiqueta">¿Cómo quieres tu web?</span>
                            <div class="segmentos">
                                @foreach ($modos as $valorModo => $textoModo)
                                    @php $marcado = $esActivo ? $modo === $valorModo : $valorModo === 'landing'; @endphp
                                    <label class="segmentos__opcion tema__opcion">
                                        <input type="radio" class="solo-lectores" name="modo" value="{{ $valorModo }}"
                                               @checked($marcado) data-modo>
                                        <span>{{ $textoModo }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="tema__acciones">
                            <a class="boton boton--secundario" href="{{ route('vista.previa', $clave) }}" target="_blank"
                               rel="noopener" data-vista-previa="{{ route('vista.previa', $clave) }}">
                                <i class="fa-regular fa-eye" aria-hidden="true"></i>
                                <span>Vista previa</span>
                            </a>

                            <x-panel.boton tipo="submit" :variante="$esActivo ? 'fantasma' : 'primario'" icono="fa-solid fa-check">
                                {{ $esActivo ? 'Guardar cambios' : 'Activar tema' }}
                            </x-panel.boton>
                        </div>
                    </form>
                </div>
            </article>
        @endforeach
    </div>

    <x-panel.tarjeta class="temas__personalizado">
        <div class="personalizado">
            <span class="personalizado__icono"><i class="fa-solid fa-wand-magic-sparkles" aria-hidden="true"></i></span>

            <div class="personalizado__textos">
                <h2 class="personalizado__titulo">¿Quieres un diseño personalizado?</h2>
                <p class="personalizado__texto">
                    Si ninguno de estos temas termina de encajar contigo, puedo hacerte uno a medida con tus colores,
                    tu logotipo y las secciones que necesites.
                </p>
            </div>

            <x-panel.boton :href="$contactoDiseno" target="_blank" rel="noopener" icono="fa-solid fa-paper-plane">
                Pídemelo aquí
            </x-panel.boton>
        </div>
    </x-panel.tarjeta>
@endsection
