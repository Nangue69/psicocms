@if ($servicios->isNotEmpty())
    <section class="seccion servicios" id="servicios">
        <div class="contenedor">
            <header class="seccion__cabecera">
                <p class="subtitulo">{{ $ajustes['frase_servicios_subtitulo'] ?? 'Servicios que ofrezco' }}</p>
                <h2 class="titulo">{{ $ajustes['frase_servicios_titulo'] ?? 'En qué puedo acompañarte' }}</h2>
            </header>

            <div class="rejilla rejilla--tres">
                @foreach ($servicios as $servicio)
                    <article class="tarjeta-servicio">
                        @if ($servicio->imagen)
                            <img class="tarjeta-servicio__imagen" src="{{ \App\Support\Imagenes::url($servicio->imagen) }}"
                                 alt="{{ $servicio->titulo }}" width="400" height="300" loading="lazy">
                        @else
                            <span class="tarjeta-servicio__icono"><i class="{{ $servicio->icono }}" aria-hidden="true"></i></span>
                        @endif

                        <h3 class="tarjeta-servicio__titulo">{{ $servicio->titulo }}</h3>

                        @if ($servicio->descripcion_corta)
                            <p class="tarjeta-servicio__texto">{{ $servicio->descripcion_corta }}</p>
                        @elseif ($servicio->descripcion)
                            <p class="tarjeta-servicio__texto">
                                {{ \Illuminate\Support\Str::limit(\App\Support\HtmlSeguro::texto($servicio->descripcion), 130) }}
                            </p>
                        @endif

                        {{-- En multipagina cada servicio tiene su propia pagina; en landing se va a reservar --}}
                        @if ($modo === 'multipagina')
                            <a class="enlace-flecha" href="{{ route('publico.servicio', $servicio->slug) }}">
                                {{ $ajustes['frase_boton_ver_mas'] ?? 'Ver más' }}
                                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        @elseif ($web->seccionActiva('reservas'))
                            <a class="enlace-flecha" href="{{ $web->enlace('reservas', $modo) }}">
                                {{ $ajustes['frase_boton_pedir_cita'] ?? 'Pedir cita' }}
                                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
