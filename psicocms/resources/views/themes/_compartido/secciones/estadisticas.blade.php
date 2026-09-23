@if ($estadisticas)
    <section class="seccion estadisticas" id="estadisticas">
        <div class="contenedor">
            <ul class="estadisticas__lista">
                @foreach ($estadisticas as $dato)
                    <li class="estadistica-web">
                        <strong class="estadistica-web__valor">{{ $dato['valor'] }}{{ $dato['sufijo'] }}</strong>
                        <span class="estadistica-web__texto">{{ $dato['texto'] }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@endif
