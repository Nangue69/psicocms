@php
    use App\Models\Cita;

    $todos = collect($planes)->flatten();
@endphp

@if ($todos->isNotEmpty())
    <section class="seccion planes" id="planes">
        <div class="contenedor">
            <header class="seccion__cabecera">
                <p class="subtitulo">{{ $ajustes['frase_planes_subtitulo'] ?? 'Planes y precios' }}</p>
                <h2 class="titulo">{{ $ajustes['frase_planes_titulo'] ?? 'Elige la modalidad que mejor se adapte a ti' }}</h2>
            </header>

            <div class="rejilla rejilla--tres">
                @foreach ($todos as $plan)
                    <article @class(['tarjeta-plan', 'tarjeta-plan--destacado' => $plan->destacado])>
                        @if ($plan->destacado)
                            <p class="tarjeta-plan__cinta">Recomendado</p>
                        @endif

                        <span class="tarjeta-plan__icono"><i class="{{ $plan->icono }}" aria-hidden="true"></i></span>

                        <h3 class="tarjeta-plan__nombre">{{ $plan->nombre }}</h3>
                        <p class="tarjeta-plan__modalidad">{{ Cita::MODALIDADES[$plan->modalidad]['texto'] ?? $plan->modalidad }}</p>

                        <p class="tarjeta-plan__precio">
                            <span>{{ rtrim(rtrim(number_format((float) $plan->precio, 2, ',', '.'), '0'), ',') }} €</span>
                            <small>/ {{ $plan->periodo }}</small>
                        </p>

                        @if ($plan->caracteristicas)
                            <ul class="tarjeta-plan__lista">
                                @foreach ($plan->caracteristicas as $caracteristica)
                                    <li><i class="fa-solid fa-check" aria-hidden="true"></i> {{ $caracteristica }}</li>
                                @endforeach
                            </ul>
                        @endif

                        @if (in_array('reservas', $secciones, true))
                            <a class="boton {{ $plan->destacado ? 'boton--primario' : 'boton--contorno' }} boton--bloque"
                               href="{{ $web->enlace('reservas', $modo) }}">
                                {{ $ajustes['frase_boton_pedir_cita'] ?? 'Pedir cita' }}
                            </a>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
