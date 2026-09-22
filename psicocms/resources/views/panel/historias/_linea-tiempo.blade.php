{{-- Linea de tiempo de la historia clinica de un paciente (pestana de su ficha). --}}
@push('estilos')
    <link rel="stylesheet" href="{{ asset_v('css/panel/historias.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset_v('js/panel/historias.js') }}" defer></script>
@endpush

<x-panel.tarjeta sin-relleno class="historia">
    <x-slot:acciones>
        <x-panel.boton tamano="pequeno" :href="route('panel.historias.crear', $paciente)" icono="fa-solid fa-plus">
            Anotar sesión
        </x-panel.boton>
    </x-slot:acciones>

    <p class="historia__aviso">
        <i class="fa-solid fa-lock" aria-hidden="true"></i>
        Todo lo que escribas y subas aquí es privado: solo se ve desde tu panel, con tu sesión iniciada.
    </p>

    @if ($sesiones->isEmpty())
        <x-panel.estado-vacio icono="fa-solid fa-notes-medical" titulo="Aún no hay sesiones registradas para este paciente"
            texto="Después de cada sesión puedes anotar lo trabajado y subir fotos o PDF escaneados de tus apuntes.">
            <x-panel.boton :href="route('panel.historias.crear', $paciente)" icono="fa-solid fa-plus">Escribir la primera</x-panel.boton>
        </x-panel.estado-vacio>
    @else
        <ol class="linea-tiempo">
            @foreach ($sesiones as $sesion)
                <li class="sesion">
                    <div class="sesion__marca" aria-hidden="true">
                        <span class="sesion__dia">{{ $sesion->fecha->format('j') }}</span>
                        <span class="sesion__mes">{{ ucfirst($sesion->fecha->translatedFormat('M')) }}</span>
                    </div>

                    <article class="sesion__cuerpo">
                        <header class="sesion__cabecera">
                            <div>
                                <h3 class="sesion__titulo">{{ $sesion->titulo ?: 'Sesión del '.$sesion->fecha->translatedFormat('j \d\e F \d\e Y') }}</h3>
                                <p class="sesion__datos">
                                    {{ ucfirst($sesion->fecha->translatedFormat('l j \d\e F \d\e Y')) }}
                                    @if ($sesion->cita)
                                        · <a href="{{ route('panel.citas.ver', $sesion->cita) }}">cita de las {{ $sesion->cita->inicio }}</a>
                                    @endif
                                </p>
                            </div>

                            <span class="sesion__acciones">
                                <x-panel.boton variante="texto" solo-icono icono="fa-solid fa-pen" :href="route('panel.historias.editar', $sesion)"
                                    aria-label="Editar la anotación" title="Editar" />
                                <form method="POST" action="{{ route('panel.historias.eliminar', $sesion) }}"
                                      data-confirmar="¿Seguro que quieres eliminar esta anotación del {{ $sesion->fecha->translatedFormat('j \d\e F \d\e Y') }}? Se borrarán también sus archivos y no se puede deshacer."
                                      data-confirmar-titulo="Eliminar anotación" data-confirmar-boton="Sí, eliminar">
                                    @csrf
                                    @method('DELETE')
                                    <x-panel.boton tipo="submit" variante="texto" solo-icono icono="fa-solid fa-trash-can"
                                        aria-label="Eliminar la anotación" title="Eliminar" />
                                </form>
                            </span>
                        </header>

                        @if ($sesion->contenido)
                            <div class="contenido-html">{!! $sesion->contenido !!}</div>
                        @endif

                        @if ($sesion->adjuntos->isNotEmpty())
                            <ul class="adjuntos">
                                @foreach ($sesion->adjuntos as $adjunto)
                                    <li class="adjunto">
                                        @if ($adjunto->es_imagen)
                                            <button type="button" class="adjunto__imagen"
                                                    data-previsualizar="{{ route('panel.historias.adjunto', $adjunto) }}"
                                                    data-nombre="{{ $adjunto->nombre_original }}">
                                                <img src="{{ route('panel.historias.adjunto', $adjunto) }}" alt="{{ $adjunto->nombre_original }}" loading="lazy">
                                            </button>
                                        @else
                                            <a class="adjunto__pdf" href="{{ route('panel.historias.adjunto', $adjunto) }}" target="_blank" rel="noopener">
                                                <i class="fa-regular fa-file-pdf" aria-hidden="true"></i>
                                                <span>PDF</span>
                                            </a>
                                        @endif

                                        <span class="adjunto__pie">
                                            <span class="adjunto__nombre" title="{{ $adjunto->nombre_original }}">{{ $adjunto->nombre_original }}</span>
                                            <a class="adjunto__descargar" href="{{ route('panel.historias.adjunto', ['adjunto' => $adjunto, 'descargar' => 1]) }}">
                                                <i class="fa-solid fa-download" aria-hidden="true"></i>
                                                <span class="solo-lectores">Descargar {{ $adjunto->nombre_original }}</span>
                                            </a>
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </article>
                </li>
            @endforeach
        </ol>
    @endif

    @if ($sesiones->total() > 0)
        <x-slot:pie>
            <x-panel.paginacion :paginador="$sesiones" elemento="anotaciones" />
        </x-slot:pie>
    @endif
</x-panel.tarjeta>

@push('modales')
    <x-panel.modal id="modal-adjunto" titulo="Archivo" icono="fa-regular fa-image" tamano="grande" class="modal-adjunto">
        <figure class="adjunto-grande">
            <img src="" alt="" data-adjunto-imagen>
        </figure>

        <x-slot:pie>
            <x-panel.boton variante="fantasma" data-cerrar-modal>Cerrar</x-panel.boton>
            <x-panel.boton href="#" icono="fa-solid fa-download" data-adjunto-descargar>Descargar</x-panel.boton>
        </x-slot:pie>
    </x-panel.modal>
@endpush
