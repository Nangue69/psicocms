@if ($especialidades->isNotEmpty())
    <section class="seccion especialidades" id="especialidades">
        <div class="contenedor">
            <header class="seccion__cabecera">
                <p class="subtitulo">{{ $ajustes['frase_especialidades_subtitulo'] ?? 'En qué puedo ayudarte' }}</p>
                <h2 class="titulo">{{ $ajustes['frase_especialidades_titulo'] ?? 'Mis especialidades' }}</h2>
            </header>

            <ul class="especialidades__lista">
                @foreach ($especialidades as $especialidad)
                    <li class="especialidad">
                        <span class="especialidad__icono"><i class="{{ $especialidad->icono }}" aria-hidden="true"></i></span>
                        <div>
                            <h3 class="especialidad__nombre">{{ $especialidad->nombre }}</h3>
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
