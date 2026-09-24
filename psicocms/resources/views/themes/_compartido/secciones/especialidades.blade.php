@if ($especialidades->isNotEmpty())
    <section class="seccion especialidades" id="especialidades">
        <div class="contenedor">
            <header class="seccion__cabecera">
                <p class="subtitulo">{{ $ajustes['frase_especialidades_subtitulo'] ?? 'En qué puedo ayudarte' }}</p>
                <h2 class="titulo">{{ $ajustes['frase_especialidades_titulo'] ?? 'Mis especialidades' }}</h2>
            </header>

            <ul class="especialidades__lista">
                @foreach ($especialidades as $especialidad)
                    {{-- Solo enlaza si le has escrito su pagina: si no, se queda como etiqueta --}}
                    <li @class(['especialidad', 'especialidad--con-pagina' => $especialidad->tiene_pagina])>
                        <span class="especialidad__icono"><i class="{{ $especialidad->icono }}" aria-hidden="true"></i></span>
                        <div>
                            <h3 class="especialidad__nombre">
                                @if ($especialidad->tiene_pagina)
                                    <a href="{{ route('publico.especialidad', $especialidad->slug) }}">
                                        {{ $especialidad->nombre }}
                                        <i class="especialidad__flecha fa-solid fa-arrow-right" aria-hidden="true"></i>
                                    </a>
                                @else
                                    {{ $especialidad->nombre }}
                                @endif
                            </h3>

                            @if ($especialidad->descripcion)
                                <p class="especialidad__texto">{{ $especialidad->descripcion }}</p>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@endif
