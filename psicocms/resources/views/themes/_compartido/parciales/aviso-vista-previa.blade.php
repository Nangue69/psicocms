{{-- Solo se ve en la vista previa del panel: recuerda que el tema aun no esta activado. --}}
<div class="aviso-previa">
    <p class="aviso-previa__texto">
        <i class="fa-regular fa-eye" aria-hidden="true"></i>
        Vista previa del tema <strong>{{ $datosTema['nombre'] ?? $tema }}</strong>
        con tus datos reales. Todavía no está activado.
        @if ($modo === 'multipagina')
            Aquí ves <strong>todas las secciones seguidas</strong> para que puedas juzgar el diseño entero;
            en tu web, con el modo «varias páginas», cada una tendrá su propia dirección.
        @else
            En modo <strong>una sola página</strong> tu web se verá tal cual, con todo seguido.
        @endif
    </p>

    <a class="aviso-previa__volver" href="{{ route('panel.web.temas') }}">Volver a elegir tema</a>
</div>
