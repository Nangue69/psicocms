{{--
    Cierra la sesion al reabrir el navegador cuando NO se marco "Mantener la sesion iniciada".
    Va en el <head> de TODAS las paginas del panel (el layout de la FASE 3 debe incluirlo).
--}}
@php
    $sesionRecordada = Auth::viaRemember() || request()->hasCookie(Auth::guard()->getRecallerName());
@endphp
<meta name="psicocms-sesion"
      data-recordada="{{ $sesionRecordada ? '1' : '0' }}"
      data-nueva="{{ session('sesion_nueva') ? '1' : '0' }}"
      data-url-salir="{{ route('acceso.salir') }}"
      data-token="{{ csrf_token() }}">
<script src="{{ asset_v('js/panel/sesion-navegador.js') }}"></script>
