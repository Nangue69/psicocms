/*
 * Categorias del blog: borrar una categoria con articulos eligiendo antes a donde se mueven.
 * El orden lo lleva ordenable.js (lista generica reutilizable).
 */
document.addEventListener('DOMContentLoaded', () => {
    const PsicoCMS = window.PsicoCMS;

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
