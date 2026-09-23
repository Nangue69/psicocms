@php
    $pasos = [
        ['fa-regular fa-calendar-check', 'Pide tu cita', 'Eliges el día y la hora que mejor te vienen, online o en consulta.'],
        ['fa-solid fa-comments', 'Nos conocemos', 'En la primera sesión hablamos de lo que te trae y de cómo puedo ayudarte.'],
        ['fa-solid fa-seedling', 'Empezamos a trabajar', 'Avanzamos a tu ritmo, con herramientas que puedes aplicar en tu día a día.'],
    ];
@endphp

<section class="seccion pasos" id="pasos">
    <div class="contenedor">
        <header class="seccion__cabecera">
            <h2 class="titulo">{{ $ajustes['frase_pasos_titulo'] ?? 'Así vamos a comenzar' }}</h2>
        </header>

        <ol class="pasos__lista">
            @foreach ($pasos as $indice => [$icono, $titulo, $texto])
                <li class="paso">
                    <span class="paso__numero">{{ $indice + 1 }}</span>
                    <span class="paso__icono"><i class="{{ $icono }}" aria-hidden="true"></i></span>
                    <h3 class="paso__titulo">{{ $titulo }}</h3>
                    <p class="paso__texto">{{ $texto }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>
