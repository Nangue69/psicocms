@extends($temas->layout('multipagina'))

@php
    $secciones = [];
    $datosPagina = App\Support\PaginasPublicas::datos('servicios');
@endphp

@section('contenido')
    <article class="servicio-detalle">
        <div class="contenedor servicio-detalle__interior">
            <div class="servicio-detalle__texto">
                @if ($servicio->icono)
                    <span class="servicio-detalle__icono" aria-hidden="true"><i class="{{ $servicio->icono }}"></i></span>
                @endif

                @if ($servicio->descripcion_corta)
                    <p class="servicio-detalle__entradilla">{{ $servicio->descripcion_corta }}</p>
                @endif

                @if ($servicio->descripcion)
                    <div class="texto-rico">{!! $servicio->descripcion !!}</div>
                @endif

                @php $accion = $web->accionPrincipal($modo); @endphp

                @if ($accion)
                    <a class="boton boton--primario boton--grande" href="{{ $accion['url'] }}"
                       @if ($accion['externo']) target="_blank" rel="noopener" @endif>
                        @if ($accion['icono'])<i class="{{ $accion['icono'] }}" aria-hidden="true"></i>@endif
                        {{ $accion['texto'] }}
                    </a>
                @endif
            </div>

            @if ($servicio->imagen)
                <div class="servicio-detalle__imagen">
                    <img src="{{ App\Support\Imagenes::url($servicio->imagen) }}" alt="{{ $servicio->titulo }}"
                         width="520" height="560" loading="lazy">
                </div>
            @endif
        </div>
    </article>

    @if ($otros->isNotEmpty())
        <section class="seccion">
            <div class="contenedor">
                <header class="seccion__cabecera">
                    <h2 class="titulo">Otras formas de acompañarte</h2>
                </header>

                <div class="rejilla rejilla--tres">
                    @foreach ($otros as $otro)
                        <article class="tarjeta-servicio">
                            @if ($otro->imagen)
                                <img class="tarjeta-servicio__imagen" src="{{ App\Support\Imagenes::url($otro->imagen) }}"
                                     alt="{{ $otro->titulo }}" width="400" height="300" loading="lazy">
                            @elseif ($otro->icono)
                                <span class="tarjeta-servicio__icono"><i class="{{ $otro->icono }}" aria-hidden="true"></i></span>
                            @endif

                            <h3 class="tarjeta-servicio__titulo">{{ $otro->titulo }}</h3>

                            @if ($otro->descripcion_corta)
                                <p class="tarjeta-servicio__texto">{{ $otro->descripcion_corta }}</p>
                            @endif

                            <a class="enlace-flecha" href="{{ route('publico.servicio', $otro->slug) }}">
                                {{ $ajustes['frase_boton_ver_mas'] ?? 'Ver más' }}
                                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
