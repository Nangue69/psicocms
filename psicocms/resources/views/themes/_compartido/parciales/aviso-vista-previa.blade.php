{{-- Solo se ve en la vista previa del panel: recuerda que el tema aun no esta activado. --}}
<div class="aviso-previa">
    <p class="aviso-previa__texto">
        <i class="fa-regular fa-eye" aria-hidden="true"></i>
        Vista previa del tema <strong>{{ $datosTema['nombre'] ?? $tema }}</strong>
        en modo <strong>{{ $modo === 'landing' ? 'una sola página' : 'varias páginas' }}</strong>, con tus datos reales.
        Todavía no está activado.
    </p>

    <a class="aviso-previa__volver" href="{{ route('panel.web.temas') }}">Volver a elegir tema</a>
</div>
