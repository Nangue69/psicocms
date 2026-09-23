{{-- Formulario de articulo (crear y editar). El HTML del contenido se limpia en el servidor. --}}
@php
    $esEdicion = $articulo->exists;
    $estado = old('estado', $articulo->estado ?? 'borrador');
    $fechaPublicacion = old('publicado_en', $articulo->publicado_en?->format('Y-m-d\TH:i'));
    $urlBase = url('/blog').'/';
@endphp

<form method="POST" action="{{ $accion }}" enctype="multipart/form-data" novalidate class="articulo-formulario"
      data-formulario-articulo data-url-slug="{{ route('panel.api.blog.slug') }}"
      data-articulo-id="{{ $articulo->id }}" data-url-base="{{ $urlBase }}">
    @csrf
    @if ($esEdicion)
        @method('PUT')
    @endif

    <div class="articulo-formulario__rejilla">
        <div class="articulo-formulario__principal">
            <x-panel.tarjeta titulo="Contenido" icono="fa-regular fa-file-lines">
                <div class="formulario__pila">
                    <x-panel.campo name="titulo" etiqueta="Título" obligatorio :valor="$articulo->titulo" maxlength="200"
                        placeholder="Por ejemplo: 5 claves para manejar la ansiedad en el trabajo" data-campo-titulo />

                    <div class="campo">
                        <label class="campo__etiqueta" for="campo-slug">Dirección del artículo</label>
                        <div class="articulo-slug">
                            <span class="articulo-slug__base">{{ $urlBase }}</span>
                            <input id="campo-slug" name="slug" type="text" maxlength="190" autocomplete="off"
                                   class="campo__control articulo-slug__control" value="{{ old('slug', $articulo->slug) }}"
                                   data-campo-slug data-manual="{{ $esEdicion ? '1' : '0' }}">
                        </div>
                        <p class="campo__ayuda">Se crea sola a partir del título. Si ya existe otra igual, se le añade un número.</p>
                    </div>

                    <div class="campo-con-contador">
                        <x-panel.campo name="extracto" etiqueta="Resumen" type="textarea" rows="3" maxlength="300"
                            :valor="$articulo->extracto" data-contador="300"
                            placeholder="Una o dos frases que inviten a leerlo. Si lo dejas vacío, se usará el principio del artículo." />
                        <span class="contador" data-contador-de="extracto" aria-live="polite"></span>
                    </div>

                    <x-panel.editor name="contenido" etiqueta="Texto del artículo" :valor="$articulo->contenido" :alto="460"
                        placeholder="Escribe aquí tu artículo. Puedes poner títulos, listas, enlaces e imágenes con la barra de arriba." />
                </div>
            </x-panel.tarjeta>

            <x-panel.tarjeta titulo="Cómo aparecerá en Google" icono="fa-brands fa-google"
                subtitulo="Opcional. Si lo dejas vacío se usan el título y el resumen.">
                <div class="formulario__pila">
                    <div class="campo-con-contador">
                        <x-panel.campo name="meta_titulo" etiqueta="Título para Google" :valor="$articulo->meta_titulo"
                            maxlength="70" data-contador="60" data-campo-meta-titulo />
                        <span class="contador" data-contador-de="meta_titulo" aria-live="polite"></span>
                    </div>
                    <div class="campo-con-contador">
                        <x-panel.campo name="meta_descripcion" etiqueta="Descripción para Google" type="textarea" rows="2"
                            maxlength="160" :valor="$articulo->meta_descripcion" data-contador="155" data-campo-meta-descripcion />
                        <span class="contador" data-contador-de="meta_descripcion" aria-live="polite"></span>
                    </div>

                    <div class="vista-google" aria-label="Vista previa en Google">
                        <span class="vista-google__etiqueta">Así se verá más o menos:</span>
                        <span class="vista-google__url" data-google-url></span>
                        <span class="vista-google__titulo" data-google-titulo></span>
                        <span class="vista-google__descripcion" data-google-descripcion></span>
                    </div>
                </div>
            </x-panel.tarjeta>
        </div>

        <aside class="articulo-formulario__lateral">
            <x-panel.tarjeta titulo="Publicación" icono="fa-regular fa-paper-plane">
                <div class="formulario__pila">
                    <fieldset class="opciones-estado">
                        <legend class="solo-lectores">Estado del artículo</legend>
                        <label class="opcion-estado">
                            <input type="radio" class="opcion-estado__entrada" name="estado" value="borrador" @checked($estado === 'borrador') data-campo-estado>
                            <span class="opcion-estado__caja">
                                <i class="fa-solid fa-pen-ruler" aria-hidden="true"></i> Borrador
                                <small>Solo lo ves tú</small>
                            </span>
                        </label>
                        <label class="opcion-estado">
                            <input type="radio" class="opcion-estado__entrada" name="estado" value="publicado" @checked($estado === 'publicado') data-campo-estado>
                            <span class="opcion-estado__caja">
                                <i class="fa-solid fa-circle-check" aria-hidden="true"></i> Publicado
                                <small>Visible en tu web</small>
                            </span>
                        </label>
                    </fieldset>
                    @error('estado')<p class="campo__error">{{ $message }}</p>@enderror

                    <x-panel.campo name="publicado_en" type="datetime-local" etiqueta="Fecha de publicación" :valor="$fechaPublicacion"
                        ayuda="Déjala vacía para usar el momento en que lo publiques. Con una fecha futura, se publicará ese día." data-campo-fecha />

                    <p class="articulo-estado" data-texto-estado aria-live="polite"></p>

                    <x-panel.boton tipo="submit" icono="fa-solid fa-check" bloque>{{ $esEdicion ? 'Guardar cambios' : 'Guardar artículo' }}</x-panel.boton>
                </div>
            </x-panel.tarjeta>

            <x-panel.tarjeta titulo="Categoría" icono="fa-solid fa-tags">
                <x-panel.select name="categoria_id" :opciones="$categorias" :seleccionado="$articulo->categoria_id"
                    vacio="Sin categoría" aria-label="Categoría" />
                <p class="campo__ayuda articulo-formulario__enlace">
                    <a href="{{ route('panel.blog.categorias') }}">Gestionar categorías</a>
                </p>
            </x-panel.tarjeta>

            <x-panel.tarjeta titulo="Imagen destacada" icono="fa-regular fa-image">
                <div class="articulo-imagen">
                    <x-panel.subida-imagen name="imagen" etiqueta="Imagen del artículo" :actual="$articulo->imagen_url"
                        ayuda="Se recorta en formato panorámico (16:9). Lo ideal son 1600 × 900 píxeles; si es más pequeña también vale, pero puede verse algo borrosa. JPG, PNG o WEBP de hasta 4 MB." />
                    @if ($articulo->imagen)
                        <label class="casilla">
                            <input type="checkbox" name="quitar_imagen" value="1" @checked(old('quitar_imagen'))>
                            Quitar la imagen actual
                        </label>
                    @endif
                </div>
            </x-panel.tarjeta>
        </aside>
    </div>

    <div class="formulario__acciones articulo-formulario__acciones">
        <x-panel.boton variante="fantasma" :href="route('panel.blog.articulos')">Volver al listado</x-panel.boton>
        <x-panel.boton tipo="submit" icono="fa-solid fa-check">{{ $esEdicion ? 'Guardar cambios' : 'Guardar artículo' }}</x-panel.boton>
    </div>
</form>
