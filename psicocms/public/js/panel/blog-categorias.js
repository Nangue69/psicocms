/*
 * Categorias del blog: ordenar arrastrando (o con las flechas) y borrar una categoria con
 * articulos eligiendo antes a donde se mueven.
 */
document.addEventListener('DOMContentLoaded', () => {
    const token = document.querySelector('meta[name="csrf-token"]').content;
    const lista = document.querySelector('[data-lista-categorias]');
    const PsicoCMS = window.PsicoCMS;

    /* --- Ordenar ------------------------------------------------------------------ */

    if (lista) {
        let arrastrada = null;
        let ordenInicial = '';

        const ordenActual = () => [...lista.querySelectorAll('[data-categoria-id]')].map((fila) => fila.dataset.categoriaId);

        const guardarOrden = async () => {
            const orden = ordenActual();

            if (orden.join(',') === ordenInicial) {
                return;
            }

            const datos = new FormData();
            datos.append('_method', 'PATCH');
            orden.forEach((id) => datos.append('orden[]', id));

            try {
                const respuesta = await fetch(lista.dataset.urlOrden, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': token, Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    body: datos,
                });

                if (!respuesta.ok) {
                    throw new Error(String(respuesta.status));
                }

                const resultado = await respuesta.json();
                ordenInicial = orden.join(',');
                PsicoCMS.toast(resultado.mensaje, 'exito');
            } catch (error) {
                PsicoCMS.toast('No se ha podido guardar el orden. Recarga la página e inténtalo de nuevo.', 'error');
            }
        };

        ordenInicial = ordenActual().join(',');

        lista.addEventListener('dragstart', (evento) => {
            arrastrada = evento.target.closest('[data-categoria-id]');
            if (!arrastrada) {
                return;
            }
            arrastrada.classList.add('categoria--arrastrando');
            evento.dataTransfer.effectAllowed = 'move';
            evento.dataTransfer.setData('text/plain', arrastrada.dataset.categoriaId);
        });

        lista.addEventListener('dragover', (evento) => {
            if (!arrastrada) {
                return;
            }
            evento.preventDefault();

            const destino = evento.target.closest('[data-categoria-id]');
            if (!destino || destino === arrastrada) {
                return;
            }

            const caja = destino.getBoundingClientRect();
            const despues = evento.clientY > caja.top + caja.height / 2;
            lista.insertBefore(arrastrada, despues ? destino.nextSibling : destino);
        });

        lista.addEventListener('drop', (evento) => {
            evento.preventDefault();
        });

        lista.addEventListener('dragend', () => {
            if (arrastrada) {
                arrastrada.classList.remove('categoria--arrastrando');
                arrastrada = null;
                guardarOrden();
            }
        });

        lista.addEventListener('click', (evento) => {
            const boton = evento.target.closest('[data-mover]');
            if (!boton) {
                return;
            }
            evento.preventDefault();

            const fila = boton.closest('[data-categoria-id]');
            const hermana = boton.dataset.mover === 'arriba' ? fila.previousElementSibling : fila.nextElementSibling;

            if (!hermana) {
                return;
            }

            if (boton.dataset.mover === 'arriba') {
                lista.insertBefore(fila, hermana);
            } else {
                lista.insertBefore(hermana, fila);
            }

            boton.focus();
            guardarOrden();
        });
    }

    /* --- Borrar una categoria con articulos ------------------------------------------ */

    const modal = document.getElementById('modal-borrar-categoria');

    if (!modal) {
        return;
    }

    const formulario = modal.querySelector('#formulario-borrar-categoria');
    const texto = modal.querySelector('[data-borrar-texto]');
    const selector = modal.querySelector('#campo-mover-a');

    document.querySelectorAll('[data-borrar-categoria]').forEach((boton) => {
        boton.addEventListener('click', (evento) => {
            evento.preventDefault();

            const total = Number(boton.dataset.total);
            formulario.action = boton.dataset.url;
            texto.textContent = `La categoría «${boton.dataset.nombre}» tiene ${total} ${total === 1 ? 'artículo' : 'artículos'}. `
                + 'No se borra ninguno: elige a qué categoría pasan antes de eliminarla.';

            [...selector.options].forEach((opcion) => {
                opcion.hidden = opcion.value === boton.dataset.borrarCategoria;
                opcion.disabled = opcion.hidden;
            });
            selector.value = '';

            PsicoCMS.modales.abrir(modal);
        });
    });
});
