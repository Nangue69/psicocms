@php use App\Support\MenuPanel; @endphp

<aside class="menu-lateral" id="menu-lateral" aria-label="Menú principal">
    <div class="menu-lateral__marca">
        <a class="menu-lateral__logo-enlace" href="{{ route('panel.inicio') }}" title="Ir al inicio del panel">
            <span class="menu-lateral__logo"><i class="fa-solid fa-seedling" aria-hidden="true"></i></span>
            <span class="menu-lateral__marca-texto">
                <span class="menu-lateral__nombre">PsicoCMS</span>
                <span class="menu-lateral__lema">Panel de gestión</span>
            </span>
        </a>
    </div>

    <div class="menu-lateral__accion">
        <x-panel.boton :href="route('panel.citas.index')" icono="fa-solid fa-plus" bloque title="Nueva cita">
            <span class="menu__texto">Nueva cita</span>
        </x-panel.boton>
    </div>

    <nav class="menu-lateral__nav">
        <ul class="menu">
            @foreach (MenuPanel::arbol() as $elemento)
                @if (isset($elemento['separador']))
                    <li class="menu__separador" role="presentation">
                        <span class="menu__texto">{{ $elemento['separador'] }}</span>
                    </li>
                @elseif (empty($elemento['hijos']))
                    <li>
                        <a class="menu__enlace {{ $elemento['activo'] ? 'menu__enlace--activo' : '' }}"
                           href="{{ $elemento['url'] }}" title="{{ $elemento['texto'] }}"
                           @if ($elemento['activo']) aria-current="page" @endif>
                            <i class="menu__icono {{ $elemento['icono'] }}" aria-hidden="true"></i>
                            <span class="menu__texto">{{ $elemento['texto'] }}</span>
                        </a>
                    </li>
                @else
                    <li class="menu__grupo {{ $elemento['activo'] ? 'menu__grupo--abierto' : '' }}"
                        data-grupo="{{ $elemento['clave'] }}" @if ($elemento['activo']) data-grupo-activo @endif>
                        <button type="button" class="menu__enlace {{ $elemento['activo'] ? 'menu__enlace--activo' : '' }}"
                                data-alternar-grupo aria-controls="submenu-{{ $elemento['clave'] }}"
                                aria-expanded="{{ $elemento['activo'] ? 'true' : 'false' }}" title="{{ $elemento['texto'] }}">
                            <i class="menu__icono {{ $elemento['icono'] }}" aria-hidden="true"></i>
                            <span class="menu__texto">{{ $elemento['texto'] }}</span>
                            <i class="menu__flecha fa-solid fa-chevron-down" aria-hidden="true"></i>
                        </button>

                        <div class="menu__submenu" id="submenu-{{ $elemento['clave'] }}">
                            <ul class="menu__lista-hijos">
                                @foreach ($elemento['hijos'] as $hijo)
                                    <li>
                                        <a class="menu__subenlace {{ $hijo['activo'] ? 'menu__subenlace--activo' : '' }}"
                                           href="{{ $hijo['url'] }}"
                                           @if ($hijo['activo']) aria-current="page" @endif>{{ $hijo['texto'] }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </li>
                @endif
            @endforeach
        </ul>
    </nav>

    <div class="menu-lateral__pie">
        <a class="menu__enlace" href="{{ route('publico.inicio') }}" target="_blank" rel="noopener" title="Ver mi web (se abre en otra pestaña)">
            <i class="menu__icono fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
            <span class="menu__texto">Ver mi web</span>
        </a>
    </div>
</aside>
