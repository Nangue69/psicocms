@props(['paginador', 'elemento' => 'resultados'])

@php
    $actual = $paginador->currentPage();
    $ultima = $paginador->lastPage();
    $paginas = collect([1, $actual - 1, $actual, $actual + 1, $ultima])
        ->filter(fn ($n) => $n >= 1 && $n <= $ultima)
        ->unique()
        ->sort()
        ->values();
@endphp

@if ($paginador->total() > 0)
    <nav {{ $attributes->merge(['class' => 'paginacion']) }} aria-label="Paginación">
        <p class="paginacion__resumen">
            Mostrando {{ $paginador->firstItem() }}–{{ $paginador->lastItem() }}
            de {{ $paginador->total() }} {{ $elemento }}
        </p>

        @if ($ultima > 1)
            <ul class="paginacion__lista">
                <li>
                    @if ($paginador->onFirstPage())
                        <span class="paginacion__enlace paginacion__enlace--desactivado" aria-disabled="true">Anterior</span>
                    @else
                        <a class="paginacion__enlace" href="{{ $paginador->previousPageUrl() }}" rel="prev">Anterior</a>
                    @endif
                </li>

                @foreach ($paginas as $indice => $pagina)
                    @if ($indice > 0 && $pagina - $paginas[$indice - 1] > 1)
                        <li><span class="paginacion__puntos" aria-hidden="true">…</span></li>
                    @endif
                    <li>
                        @if ($pagina === $actual)
                            <span class="paginacion__enlace paginacion__enlace--actual" aria-current="page">{{ $pagina }}</span>
                        @else
                            <a class="paginacion__enlace" href="{{ $paginador->url($pagina) }}"
                               aria-label="Página {{ $pagina }}">{{ $pagina }}</a>
                        @endif
                    </li>
                @endforeach

                <li>
                    @if ($paginador->hasMorePages())
                        <a class="paginacion__enlace" href="{{ $paginador->nextPageUrl() }}" rel="next">Siguiente</a>
                    @else
                        <span class="paginacion__enlace paginacion__enlace--desactivado" aria-disabled="true">Siguiente</span>
                    @endif
                </li>
            </ul>
        @endif
    </nav>
@endif
