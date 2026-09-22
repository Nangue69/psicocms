@props(['accion' => null, 'limpiar' => null])

<form method="GET" action="{{ $accion ?? url()->current() }}" role="search" {{ $attributes->merge(['class' => 'filtros']) }}>
    <div class="filtros__campos">
        {{ $slot }}
    </div>
    <div class="filtros__acciones">
        <x-panel.boton tipo="submit" variante="secundario" icono="fa-solid fa-filter">Filtrar</x-panel.boton>
        @if (collect(request()->query())->except('page')->filter()->isNotEmpty())
            <x-panel.boton variante="texto" :href="$limpiar ?? url()->current()" icono="fa-solid fa-xmark">Limpiar</x-panel.boton>
        @endif
    </div>
</form>
