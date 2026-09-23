{{-- Barra de acciones que aparece en el movil, siempre a mano. --}}
<div class="acciones-flotantes">
    @if (in_array('reservas', $secciones, true))
        <a class="acciones-flotantes__accion acciones-flotantes__accion--principal" href="{{ $web->enlace('reservas', $modo) }}">
            <i class="fa-regular fa-calendar-check" aria-hidden="true"></i>
            <span>{{ $ajustes['frase_boton_pedir_cita'] ?? 'Pedir cita' }}</span>
        </a>
    @endif

    @if ($contacto['telefono_enlace'])
        <a class="acciones-flotantes__accion" href="{{ $contacto['telefono_enlace'] }}">
            <i class="fa-solid fa-phone" aria-hidden="true"></i>
            <span>Llamar</span>
        </a>
    @endif

    @if ($contacto['whatsapp_enlace'])
        <a class="acciones-flotantes__accion" href="{{ $contacto['whatsapp_enlace'] }}" target="_blank" rel="noopener">
            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
            <span>WhatsApp</span>
        </a>
    @endif

    @if ($contacto['email_enlace'])
        <a class="acciones-flotantes__accion" href="{{ $contacto['email_enlace'] }}">
            <i class="fa-regular fa-envelope" aria-hidden="true"></i>
            <span>Email</span>
        </a>
    @endif
</div>
