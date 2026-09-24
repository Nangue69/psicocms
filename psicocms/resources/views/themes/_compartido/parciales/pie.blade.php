@php
    $redes = collect(App\Support\RedesSociales::REDES)
        ->filter(fn ($red, $clave) => ! empty($ajustes[$clave]));

    if (! $web->seccionActiva('redes')) {
        $redes = collect();
    }
@endphp

<footer class="pie">
    <div class="contenedor pie__interior">
        <div class="pie__marca">
            <a class="marca" href="{{ $web->enlace('inicio', $modo) }}">
                @if ($web->imagen('logo'))
                    <img class="marca__logo" src="{{ $web->imagen('logo') }}" alt="" width="40" height="40" loading="lazy">
                @endif
                <span class="marca__nombre">{{ $nombre }}</span>
            </a>

            <p class="pie__descripcion">
                {{ $ajustes['frase_footer_descripcion'] ?? 'Psicología y asesoramiento para ayudarte a comprender lo que te pasa.' }}
            </p>

            @if ($redes->isNotEmpty())
                <ul class="pie__redes" aria-label="{{ $ajustes['frase_footer_redes'] ?? 'Sígueme en:' }}">
                    @foreach ($redes as $clave => $red)
                        <li>
                            <a href="{{ $ajustes[$clave] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $red['nombre'] }}">
                                <i class="{{ $red['icono'] }}" aria-hidden="true"></i>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="pie__columna">
            <h2 class="pie__titulo">Secciones</h2>
            <ul class="pie__lista">
                @foreach ($navegacion ?? [] as $seccion => $texto)
                    <li><a href="{{ $web->enlace($seccion, $modo) }}">{{ $texto }}</a></li>
                @endforeach
            </ul>
        </div>

        <div class="pie__columna">
            <h2 class="pie__titulo">Contacto</h2>
            <ul class="pie__lista pie__lista--datos">
                @if ($contacto['telefono'])
                    <li><i class="fa-solid fa-phone" aria-hidden="true"></i> <a href="{{ $contacto['telefono_enlace'] }}">{{ $contacto['telefono'] }}</a></li>
                @endif
                @if ($contacto['email'])
                    <li><i class="fa-regular fa-envelope" aria-hidden="true"></i> <a href="{{ $contacto['email_enlace'] }}">{{ $contacto['email'] }}</a></li>
                @endif
                @if ($contacto['direccion'])
                    <li><i class="fa-solid fa-location-dot" aria-hidden="true"></i> {{ trim($contacto['direccion'].', '.$contacto['ciudad'], ', ') }}</li>
                @endif
                @if ($contacto['horario'])
                    <li>
                        <i class="fa-regular fa-clock" aria-hidden="true"></i>
                        <span>{{ $ajustes['frase_footer_horario'] ?? 'Horario de consulta:' }} {{ $contacto['horario'] }}</span>
                    </li>
                @endif
            </ul>
        </div>
    </div>

    <div class="contenedor pie__legal">
        <p>© {{ date('Y') }} {{ $nombre }}@if (! empty($ajustes['numero_colegiado'])) · Colegiada nº {{ $ajustes['numero_colegiado'] }}@endif</p>
    </div>
</footer>
