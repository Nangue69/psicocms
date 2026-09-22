@props(['icono' => 'fa-regular fa-folder-open', 'titulo', 'texto' => null])

<div {{ $attributes->merge(['class' => 'estado-vacio']) }}>
    <span class="estado-vacio__icono"><i class="{{ $icono }}" aria-hidden="true"></i></span>
    <h2 class="estado-vacio__titulo">{{ $titulo }}</h2>
    @if ($texto)
        <p class="estado-vacio__texto">{{ $texto }}</p>
    @endif
    @if (! $slot->isEmpty())
        <div class="estado-vacio__acciones">{{ $slot }}</div>
    @endif
</div>
