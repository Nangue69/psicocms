/*
 * Interacciones generales de la barra superior y del contenido:
 *   - Desplegables (notificaciones y menu de usuario).
 *   - Atajo de teclado "/" para ir al buscador.
 *   - Avisos que se pueden cerrar.
 *   - Botones con data-toast="texto" (y data-toast-tipo) que muestran una notificacion.
 */
document.addEventListener('DOMContentLoaded', () => {
    const desplegables = [...document.querySelectorAll('[data-desplegable]')];

    const cerrarDesplegable = (desplegable) => {
        desplegable.classList.remove('desplegable--abierto');
        desplegable.querySelector('[data-desplegable-boton]').setAttribute('aria-expanded', 'false');
    };

    const cerrarTodos = (excepto = null) => {
        desplegables.filter((desplegable) => desplegable !== excepto).forEach(cerrarDesplegable);
    };

    desplegables.forEach((desplegable) => {
        const boton = desplegable.querySelector('[data-desplegable-boton]');

        boton.addEventListener('click', (evento) => {
            evento.preventDefault();

            const abrir = !desplegable.classList.contains('desplegable--abierto');
            cerrarTodos(desplegable);
            desplegable.classList.toggle('desplegable--abierto', abrir);
            boton.setAttribute('aria-expanded', String(abrir));
        });
    });

    document.addEventListener('click', (evento) => {
        if (!evento.target.closest('[data-desplegable]')) {
            cerrarTodos();
        }
    });

    document.addEventListener('keydown', (evento) => {
        if (evento.key === 'Escape') {
            const abierto = desplegables.find((desplegable) => desplegable.classList.contains('desplegable--abierto'));

            if (abierto) {
                cerrarDesplegable(abierto);
                abierto.querySelector('[data-desplegable-boton]').focus();
            }
        }

        const escribiendo = evento.target.closest('input, textarea, select, [contenteditable="true"]');
        const buscador = document.getElementById('buscador-panel');

        if (evento.key === '/' && !escribiendo && buscador && buscador.offsetParent !== null) {
            evento.preventDefault();
            buscador.focus();
        }
    });

    document.addEventListener('click', (evento) => {
        const boton = evento.target.closest('[data-cerrar-aviso]');

        if (!boton) {
            return;
        }

        evento.preventDefault();

        const aviso = boton.closest('[data-aviso-descartable]');

        if (aviso) {
            aviso.remove();
        }
    });

    document.addEventListener('click', (evento) => {
        const disparador = evento.target.closest('[data-toast]');

        if (disparador && window.PsicoCMS && window.PsicoCMS.toast) {
            window.PsicoCMS.toast(disparador.dataset.toast, disparador.dataset.toastTipo || 'info');
        }
    });
});
