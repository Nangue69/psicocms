/*
 * Confirmacion antes de enviar formularios peligrosos (sustituye a confirm()).
 * Basta con marcar el formulario:
 *   <form method="POST" data-confirmar="¿Seguro que quieres borrar la cita de Ana?"
 *         data-confirmar-titulo="Borrar cita" data-confirmar-boton="Sí, borrar">
 */
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('modal-confirmar');
    const modales = window.PsicoCMS && window.PsicoCMS.modales;

    if (!modal || !modales) {
        return;
    }

    const titulo = modal.querySelector('[data-modal-titulo]');
    const mensaje = modal.querySelector('[data-confirmar-mensaje]');
    const aceptar = modal.querySelector('[data-confirmar-aceptar]');
    const textoAceptar = aceptar.querySelector('span');

    let pendiente = null;

    document.addEventListener('submit', (evento) => {
        const formulario = evento.target.closest('form[data-confirmar]');

        if (!formulario) {
            return;
        }

        if (formulario.dataset.confirmado === '1') {
            delete formulario.dataset.confirmado;
            return;
        }

        evento.preventDefault();

        pendiente = { formulario, boton: evento.submitter };
        titulo.textContent = formulario.dataset.confirmarTitulo || '¿Estás segura?';
        mensaje.textContent = formulario.dataset.confirmar || 'Esta acción no se puede deshacer.';
        textoAceptar.textContent = formulario.dataset.confirmarBoton || 'Sí, borrar';

        modales.abrir(modal);
    });

    aceptar.addEventListener('click', (evento) => {
        evento.preventDefault();

        if (!pendiente) {
            return;
        }

        const { formulario, boton } = pendiente;
        pendiente = null;
        formulario.dataset.confirmado = '1';
        modales.cerrar();

        if (typeof formulario.requestSubmit === 'function') {
            formulario.requestSubmit(boton && formulario.contains(boton) ? boton : undefined);
        } else {
            formulario.submit();
        }
    });

    modal.addEventListener('modal:cerrado', () => {
        pendiente = null;
    });
});
