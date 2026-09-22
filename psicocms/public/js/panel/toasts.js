/*
 * Notificaciones flotantes del panel (sustituyen a alert()).
 *   PsicoCMS.toast('Cita guardada correctamente', 'exito');   // exito | error | atencion | info
 * Al cargar la pagina muestra los mensajes flash que el servidor deja en #toasts.
 */
(() => {
    const PsicoCMS = (window.PsicoCMS = window.PsicoCMS || {});

    const ICONOS = {
        exito: 'fa-solid fa-circle-check',
        error: 'fa-solid fa-circle-exclamation',
        atencion: 'fa-solid fa-triangle-exclamation',
        info: 'fa-solid fa-circle-info',
    };

    const DURACION_MS = 5000;

    const quitar = (toast) => {
        if (toast.classList.contains('toast--saliendo')) {
            return;
        }

        toast.classList.add('toast--saliendo');
        toast.addEventListener('animationend', () => toast.remove(), { once: true });
        setTimeout(() => toast.remove(), 400);
    };

    const crearIcono = (clases) => {
        const icono = document.createElement('i');
        icono.className = clases;
        icono.setAttribute('aria-hidden', 'true');
        return icono;
    };

    const toast = (texto, tipo = 'info') => {
        const contenedor = document.getElementById('toasts');

        if (!contenedor || !texto) {
            return;
        }

        const elemento = document.createElement('div');
        elemento.className = `toast toast--${tipo}`;
        elemento.setAttribute('role', tipo === 'error' ? 'alert' : 'status');

        const cuerpo = document.createElement('p');
        cuerpo.className = 'toast__texto';
        cuerpo.textContent = texto;

        const cerrar = document.createElement('button');
        cerrar.type = 'button';
        cerrar.className = 'toast__cerrar';
        cerrar.setAttribute('aria-label', 'Cerrar notificación');
        cerrar.appendChild(crearIcono('fa-solid fa-xmark'));
        cerrar.addEventListener('click', (evento) => {
            evento.preventDefault();
            quitar(elemento);
        });

        elemento.append(crearIcono(`toast__icono ${ICONOS[tipo] || ICONOS.info}`), cuerpo, cerrar);
        contenedor.appendChild(elemento);

        let temporizador = setTimeout(() => quitar(elemento), tipo === 'error' ? DURACION_MS * 1.6 : DURACION_MS);

        elemento.addEventListener('mouseenter', () => clearTimeout(temporizador));
        elemento.addEventListener('mouseleave', () => {
            temporizador = setTimeout(() => quitar(elemento), 2500);
        });
    };

    PsicoCMS.toast = toast;

    document.addEventListener('DOMContentLoaded', () => {
        const contenedor = document.getElementById('toasts');

        if (!contenedor) {
            return;
        }

        ['exito', 'error', 'atencion'].forEach((tipo) => {
            if (contenedor.dataset[tipo]) {
                toast(contenedor.dataset[tipo], tipo);
            }
        });
    });
})();
