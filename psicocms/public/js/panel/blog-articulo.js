/*
 * Formulario de articulo: direccion (slug) automatica y sin repetir, contadores de caracteres,
 * vista previa en Google y texto que explica cuando se vera el articulo en la web.
 */
document.addEventListener('DOMContentLoaded', () => {
    const formulario = document.querySelector('[data-formulario-articulo]');

    if (!formulario) {
        return;
    }

    const titulo = formulario.querySelector('[data-campo-titulo]');
    const slug = formulario.querySelector('[data-campo-slug]');
    const extracto = formulario.querySelector('textarea[name="extracto"]');
    const metaTitulo = formulario.querySelector('[data-campo-meta-titulo]');
    const metaDescripcion = formulario.querySelector('[data-campo-meta-descripcion]');
    const fecha = formulario.querySelector('[data-campo-fecha]');
    const estados = [...formulario.querySelectorAll('[data-campo-estado]')];
    const textoEstado = formulario.querySelector('[data-texto-estado]');
    const google = {
        url: formulario.querySelector('[data-google-url]'),
        titulo: formulario.querySelector('[data-google-titulo]'),
        descripcion: formulario.querySelector('[data-google-descripcion]'),
    };

    let espera = null;
    let peticion = 0;

    /* --- Direccion (slug) ------------------------------------------------------ */

    const pedirSlug = async (texto) => {
        const numero = ++peticion;
        const url = new URL(formulario.dataset.urlSlug, window.location.origin);
        url.searchParams.set('texto', texto);
        if (formulario.dataset.articuloId) {
            url.searchParams.set('ignorar', formulario.dataset.articuloId);
        }

        try {
            const respuesta = await fetch(url, { headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
            if (!respuesta.ok || numero !== peticion) {
                return;
            }
            const datos = await respuesta.json();
            slug.value = datos.slug;
            pintarGoogle();
        } catch (error) {
            // Sin conexion: el servidor calculara la direccion al guardar.
        }
    };

    const programarSlug = (texto) => {
        clearTimeout(espera);
        espera = setTimeout(() => pedirSlug(texto), 350);
    };

    titulo.addEventListener('input', () => {
        if (slug.dataset.manual !== '1') {
            programarSlug(titulo.value);
        }
        pintarGoogle();
    });

    slug.addEventListener('input', () => {
        slug.dataset.manual = slug.value.trim() ? '1' : '0';
    });

    slug.addEventListener('change', () => {
        pedirSlug(slug.value.trim() || titulo.value);
    });

    /* --- Contadores de caracteres ------------------------------------------------ */

    formulario.querySelectorAll('[data-contador-de]').forEach((contador) => {
        const campo = formulario.querySelector(`[name="${contador.dataset.contadorDe}"]`);
        if (!campo) {
            return;
        }

        const ideal = Number(campo.dataset.contador) || 0;
        const maximo = Number(campo.getAttribute('maxlength')) || ideal;

        const actualizar = () => {
            const largo = campo.value.length;
            contador.textContent = `${largo} / ${ideal}`;
            contador.classList.toggle('contador--aviso', largo > ideal && largo <= maximo);
            contador.classList.toggle('contador--error', largo > maximo);
        };

        campo.addEventListener('input', actualizar);
        actualizar();
    });

    /* --- Vista previa en Google ---------------------------------------------------- */

    const recortar = (texto, largo) => (texto.length > largo ? `${texto.slice(0, largo - 1).trim()}…` : texto);

    const pintarGoogle = () => {
        const tituloGoogle = (metaTitulo.value.trim() || titulo.value.trim() || 'Título de tu artículo');
        const descripcion = metaDescripcion.value.trim() || extracto.value.trim()
            || 'Añade un resumen o una descripción para que la gente sepa de qué trata el artículo.';

        google.url.textContent = `${formulario.dataset.urlBase}${slug.value || 'direccion-del-articulo'}`;
        google.titulo.textContent = recortar(tituloGoogle, 60);
        google.descripcion.textContent = recortar(descripcion, 158);
    };

    [metaTitulo, metaDescripcion, extracto, slug].forEach((campo) => campo.addEventListener('input', pintarGoogle));

    /* --- Cuando se vera el articulo -------------------------------------------------- */

    const formatoFecha = new Intl.DateTimeFormat('es', { weekday: 'long', day: 'numeric', month: 'long', hour: '2-digit', minute: '2-digit' });

    const pintarEstado = () => {
        const publicado = estados.some((opcion) => opcion.checked && opcion.value === 'publicado');
        const cuando = fecha.value ? new Date(fecha.value) : null;

        let texto = 'Como borrador no se ve en tu web. Cuando esté listo, marca «Publicado» y guarda.';
        let clase = 'borrador';

        if (publicado && cuando && cuando > new Date()) {
            texto = `Se publicará solo el ${formatoFecha.format(cuando)}.`;
            clase = 'programado';
        } else if (publicado) {
            texto = 'Se verá en tu web en cuanto guardes.';
            clase = 'publicado';
        }

        textoEstado.textContent = texto;
        textoEstado.className = `articulo-estado articulo-estado--${clase}`;
    };

    estados.forEach((opcion) => opcion.addEventListener('change', pintarEstado));
    fecha.addEventListener('input', pintarEstado);

    if (!slug.value && titulo.value) {
        pedirSlug(titulo.value);
    }

    pintarGoogle();
    pintarEstado();
});
