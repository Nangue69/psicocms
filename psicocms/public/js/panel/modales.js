/*
 * Ventanas modales del panel.
 *   Abrir:  <button data-abrir-modal="id-del-modal">  o  PsicoCMS.modales.abrir('id')
 *   Cerrar: cualquier elemento con data-cerrar-modal, la tecla Esc o PsicoCMS.modales.cerrar()
 * Mantiene el foco dentro del modal mientras esta abierto y lo devuelve al cerrar.
 */
(() => {
    const PsicoCMS = (window.PsicoCMS = window.PsicoCMS || {});

    const SELECTOR_ENFOCABLES = [
        'a[href]',
        'button:not([disabled])',
        'input:not([disabled]):not([type="hidden"])',
        'select:not([disabled])',
        'textarea:not([disabled])',
        '[tabindex]:not([tabindex="-1"])',
    ].join(',');

    let modalAbierto = null;
    let focoAnterior = null;
    let temporizadorCierre = null;

    const enfocables = (contenedor) => [...contenedor.querySelectorAll(SELECTOR_ENFOCABLES)]
        .filter((elemento) => elemento.offsetParent !== null);

    const enfocarInicial = (modal) => {
        const preferido = modal.querySelector('[data-foco-inicial]')
            || enfocables(modal.querySelector('.modal__cuerpo'))[0]
            || (modal.querySelector('.modal__pie') && enfocables(modal.querySelector('.modal__pie'))[0])
            || modal.querySelector('.modal__cerrar');

        if (preferido) {
            preferido.focus();
        }
    };

    const cerrar = () => {
        if (!modalAbierto) {
            return;
        }

        const modal = modalAbierto;
        modalAbierto = null;

        modal.classList.remove('modal--visible');
        document.body.classList.remove('modal-abierto');

        temporizadorCierre = setTimeout(() => {
            modal.hidden = true;
        }, 200);

        if (focoAnterior && typeof focoAnterior.focus === 'function') {
            focoAnterior.focus();
        }

        modal.dispatchEvent(new CustomEvent('modal:cerrado'));
    };

    const abrir = (objetivo) => {
        const modal = typeof objetivo === 'string' ? document.getElementById(objetivo) : objetivo;

        if (!modal) {
            return;
        }

        // Al pasar de un modal a otro, el anterior se oculta ya: si quedara transparente pero sin
        // ocultar, taparia al nuevo y se quedaria con todos los clics.
        if (modalAbierto && modalAbierto !== modal) {
            const anterior = modalAbierto;
            cerrar();
            clearTimeout(temporizadorCierre);
            anterior.hidden = true;
        }

        clearTimeout(temporizadorCierre);
        focoAnterior = document.activeElement;
        modal.hidden = false;
        document.body.classList.add('modal-abierto');
        modalAbierto = modal;

        requestAnimationFrame(() => {
            modal.classList.add('modal--visible');
            enfocarInicial(modal);
        });

        modal.dispatchEvent(new CustomEvent('modal:abierto'));
    };

    document.addEventListener('click', (evento) => {
        const disparador = evento.target.closest('[data-abrir-modal]');

        if (disparador) {
            evento.preventDefault();
            abrir(disparador.dataset.abrirModal);
            return;
        }

        const cerrador = evento.target.closest('[data-cerrar-modal]');

        if (cerrador && modalAbierto && modalAbierto.contains(cerrador)) {
            evento.preventDefault();
            cerrar();
        }
    });

    document.addEventListener('keydown', (evento) => {
        if (!modalAbierto) {
            return;
        }

        if (evento.key === 'Escape') {
            evento.preventDefault();
            cerrar();
            return;
        }

        if (evento.key !== 'Tab') {
            return;
        }

        const lista = enfocables(modalAbierto);

        if (!lista.length) {
            return;
        }

        const primero = lista[0];
        const ultimo = lista[lista.length - 1];

        if (evento.shiftKey && document.activeElement === primero) {
            evento.preventDefault();
            ultimo.focus();
        } else if (!evento.shiftKey && document.activeElement === ultimo) {
            evento.preventDefault();
            primero.focus();
        }
    });

    PsicoCMS.modales = { abrir, cerrar };
})();
