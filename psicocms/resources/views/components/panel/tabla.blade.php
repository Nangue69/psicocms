@props(['descripcion' => null])

<div class="tabla-contenedor">
    <table {{ $attributes->merge(['class' => 'tabla']) }}>
        @if ($descripcion)
            <caption class="solo-lectores">{{ $descripcion }}</caption>
        @endif
        @isset($cabecera)
            <thead>
                <tr>{{ $cabecera }}</tr>
            </thead>
        @endisset
        <tbody>
            {{ $slot }}
        </tbody>
    </table>
</div>
