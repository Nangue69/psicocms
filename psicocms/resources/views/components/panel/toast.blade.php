{{--
    Contenedor de notificaciones: muestra los mensajes flash de la peticion anterior.
    Desde JS: PsicoCMS.toast('Cita guardada', 'exito').
--}}
@php
    $errorGeneral = session('error') ?? ($errors->any() ? 'Revisa los campos marcados: hay datos que corregir.' : null);
@endphp

<div class="toasts" id="toasts" role="region" aria-label="Notificaciones" aria-live="polite"
     @if (session('exito')) data-exito="{{ session('exito') }}" @endif
     @if ($errorGeneral) data-error="{{ $errorGeneral }}" @endif
     @if (session('aviso')) data-atencion="{{ session('aviso') }}" @endif></div>
