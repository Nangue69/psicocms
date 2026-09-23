@php
    $navegacion = collect($secciones)
        ->filter(fn ($seccion) => in_array($seccion, ['sobre-mi', 'servicios', 'especialidades', 'planes', 'blog', 'faq', 'contacto'], true))
        ->mapWithKeys(fn ($seccion) => [$seccion => [
            'sobre-mi' => 'Sobre mí',
            'servicios' => 'Servicios',
            'especialidades' => 'Especialidades',
            'planes' => 'Precios',
            'blog' => 'Blog',
            'faq' => 'Preguntas',
            'contacto' => 'Contacto',
        ][$seccion]]);
@endphp

<header class="cabecera" data-cabecera>
    <div class="contenedor cabecera__interior">
        <a class="marca" href="{{ $web->enlace('inicio', $modo) }}">
            @if ($web->imagen('logo'))
                <img class="marca__logo" src="{{ $web->imagen('logo') }}" alt="" width="40" height="40">
            @endif
            <span class="marca__nombre">{{ $nombre }}</span>
        </a>

        <nav class="navegacion" aria-label="Menú principal">
            <ul class="navegacion__lista">
                @foreach ($navegacion as $seccion => $texto)
                    <li><a class="navegacion__enlace" href="{{ $web->enlace($seccion, $modo) }}">{{ $texto }}</a></li>
                @endforeach
            </ul>
        </nav>

        <div class="cabecera__acciones">
            @if ($contacto['telefono'])
                <a class="cabecera__telefono" href="{{ $contacto['telefono_enlace'] }}">
                    <i class="fa-solid fa-phone" aria-hidden="true"></i>
                    <span>{{ $contacto['telefono'] }}</span>
                </a>
            @endif

            @php $accion = $web->accionPrincipal($modo, $ajustes['frase_hero_boton'] ?? null); @endphp

            @if ($accion)
                <a class="boton boton--primario" href="{{ $accion['url'] }}"
                   @if ($accion['externo']) target="_blank" rel="noopener" @endif>
                    @if ($accion['icono'])<i class="{{ $accion['icono'] }}" aria-hidden="true"></i>@endif
                    {{ $accion['texto'] }}
                </a>
            @endif

            <button type="button" class="cabecera__menu" data-abrir-menu aria-expanded="false" aria-controls="menu-movil">
                <span class="solo-lectores">Abrir el menú</span>
                <i class="fa-solid fa-bars" aria-hidden="true"></i>
            </button>
        </div>
    </div>

    @include('themes._compartido.parciales.menu-movil')
</header>
