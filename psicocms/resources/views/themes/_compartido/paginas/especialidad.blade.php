@extends($temas->layout('multipagina'))

@php $secciones = []; @endphp

@section('contenido')
    <article class="especialidad-detalle">
        <div class="contenedor especialidad-detalle__interior">
            <nav class="miga" aria-label="Estás aquí">
                <a href="{{ $web->enlace('inicio', $modo) }}">Inicio</a>
                <span aria-hidden="true">/</span>
                <a href="{{ $web->enlace('especialidades', $modo) }}">Especialidades</a>
            </nav>

            <header class="especialidad-detalle__cabecera">
                @if ($especialidad->icono)
                    <span class="especialidad-detalle__icono" aria-hidden="true">
                        <i class="{{ $especialidad->icono }}"></i>
                    </span>
                @endif

                <h1 class="especialidad-detalle__titulo">{{ $especialidad->nombre }}</h1>

                @if ($especialidad->descripcion)
                    <p class="especialidad-detalle__entradilla">{{ $especialidad->descripcion }}</p>
                @endif
            </header>

            <div class="especialidad-detalle__cuerpo texto-rico">
                {!! $especialidad->contenido !!}
            </div>

            @php $accion = $web->accionPrincipal($modo); @endphp

            @if ($accion)
                <div class="especialidad-detalle__accion">
                    <p class="especialidad-detalle__llamada">
                        ¿Te suena de algo lo que acabas de leer? Hablemos.
                    </p>

                    <a class="boton boton--primario boton--grande" href="{{ $accion['url'] }}"
                       @if ($accion['externo']) target="_blank" rel="noopener" @endif>
                        @if ($accion['icono'])<i class="{{ $accion['icono'] }}" aria-hidden="true"></i>@endif
                        {{ $accion['texto'] }}
                    </a>
                </div>
            @endif
        </div>
    </article>

    @if ($otras->isNotEmpty())
        <section class="seccion seccion--alterna">
            <div class="contenedor">
                <header class="seccion__cabecera">
                    <h2 class="titulo">En qué más puedo acompañarte</h2>
                </header>

                <ul class="especialidades__lista">
                    @foreach ($otras as $otra)
                        <li class="especialidad">
                            <span class="especialidad__icono"><i class="{{ $otra->icono }}" aria-hidden="true"></i></span>
                            <div>
                                <h3 class="especialidad__nombre">
                                    <a href="{{ route('publico.especialidad', $otra->slug) }}">{{ $otra->nombre }}</a>
                                </h3>
                                @if ($otra->descripcion)
                                    <p class="especialidad__texto">{{ $otra->descripcion }}</p>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif
@endsection
