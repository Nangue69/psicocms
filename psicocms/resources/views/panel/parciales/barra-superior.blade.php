@php
    $psicologa = auth()->user();
    $avatar = $psicologa->avatar ? \Illuminate\Support\Facades\Storage::url($psicologa->avatar) : null;
@endphp

<header class="barra-superior">
    <div class="barra-superior__izquierda">
        <button type="button" class="barra-superior__boton" id="alternar-menu"
                aria-controls="menu-lateral" aria-expanded="true" aria-label="Contraer el menú">
            <i class="fa-solid fa-bars" aria-hidden="true"></i>
        </button>

        <form class="buscador" method="GET" action="{{ route('panel.buscar') }}" role="search">
            <label class="solo-lectores" for="buscador-panel">Buscar en el panel</label>
            <i class="buscador__icono fa-solid fa-magnifying-glass" aria-hidden="true"></i>
            <input class="buscador__campo" type="search" id="buscador-panel" name="q"
                   value="{{ request()->routeIs('panel.buscar') ? request('q') : '' }}"
                   placeholder="Buscar pacientes, citas, artículos…" autocomplete="off">
            <kbd class="buscador__atajo" title="Pulsa / para buscar">/</kbd>
        </form>
    </div>

    <div class="barra-superior__derecha">
        <a class="barra-superior__boton buscador-movil" href="{{ route('panel.buscar') }}" aria-label="Buscar">
            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
        </a>

        <div class="desplegable" data-desplegable>
            <button type="button" class="barra-superior__boton" data-desplegable-boton
                    aria-expanded="false" aria-haspopup="true" aria-label="Notificaciones" title="Notificaciones">
                <i class="fa-regular fa-bell" aria-hidden="true"></i>
            </button>
            <div class="desplegable__panel desplegable__panel--ancho">
                <div class="desplegable__cabecera">
                    <p class="desplegable__titulo">Notificaciones</p>
                </div>
                <x-panel.estado-vacio icono="fa-regular fa-bell-slash" titulo="Todo al día"
                    texto="Aquí te avisaremos cuando alguien reserve una cita desde tu web."
                    class="estado-vacio--compacto" />
            </div>
        </div>

        <button type="button" class="barra-superior__boton" data-abrir-modal="modal-apariencia"
                aria-label="Apariencia del panel" title="Apariencia: tema claro u oscuro">
            <i class="fa-solid fa-circle-half-stroke" aria-hidden="true"></i>
        </button>

        <div class="desplegable desplegable--hover">
            <a class="barra-superior__boton" href="{{ route('panel.ayuda') }}"
               aria-label="Ayuda" title="Ayuda: aprende a usar tu panel paso a paso">
                <i class="fa-regular fa-circle-question" aria-hidden="true"></i>
            </a>

            <div class="desplegable__panel">
                <div class="desplegable__cabecera">
                    <p class="desplegable__titulo">¿Te echo una mano?</p>
                    <p class="desplegable__subtitulo">Lo que más se consulta</p>
                </div>

                @foreach ([
                    'disponibilidad' => ['Configurar mi disponibilidad', 'fa-regular fa-clock'],
                    'citas' => ['Gestionar mis citas', 'fa-regular fa-calendar-check'],
                    'historias' => ['Historias clínicas', 'fa-regular fa-file-lines'],
                    'correo' => ['Avisos por correo', 'fa-regular fa-envelope'],
                    'dudas' => ['Dudas frecuentes', 'fa-regular fa-circle-question'],
                ] as $ancla => [$texto, $icono])
                    <a class="desplegable__opcion" href="{{ route('panel.ayuda') }}#{{ $ancla }}">
                        <i class="{{ $icono }}" aria-hidden="true"></i> {{ $texto }}
                    </a>
                @endforeach

                <div class="desplegable__separador"></div>

                <a class="desplegable__opcion" href="{{ route('panel.ayuda') }}">
                    <i class="fa-regular fa-life-ring" aria-hidden="true"></i> Ver toda la ayuda
                </a>
            </div>
        </div>

        <span class="barra-superior__separador" aria-hidden="true"></span>

        <div class="desplegable" data-desplegable>
            <button type="button" class="usuario" data-desplegable-boton aria-expanded="false" aria-haspopup="true"
                    aria-label="Tu cuenta: {{ $psicologa->nombre_completo }}">
                <span class="avatar">
                    @if ($avatar)
                        <img src="{{ $avatar }}" alt="">
                    @else
                        {{ $psicologa->iniciales }}
                    @endif
                </span>
                <span class="usuario__nombre">{{ $psicologa->nombre }}</span>
                <i class="usuario__flecha fa-solid fa-chevron-down" aria-hidden="true"></i>
            </button>

            <div class="desplegable__panel">
                <div class="desplegable__cabecera">
                    <p class="desplegable__titulo">{{ $psicologa->nombre_completo }}</p>
                    <p class="desplegable__subtitulo">{{ $psicologa->email }}</p>
                </div>

                <a class="desplegable__opcion" href="{{ route('panel.perfil') }}">
                    <i class="fa-regular fa-user" aria-hidden="true"></i> Mi perfil
                </a>
                <a class="desplegable__opcion" href="{{ route('publico.inicio') }}" target="_blank" rel="noopener">
                    <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i> Ver mi web
                </a>

                <div class="desplegable__separador"></div>

                <form method="POST" action="{{ route('acceso.salir') }}">
                    @csrf
                    <button type="submit" class="desplegable__opcion desplegable__opcion--peligro">
                        <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i> Cerrar sesión
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
