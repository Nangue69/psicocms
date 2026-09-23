/*
 * Gestion web: elegir icono con vista previa y lista de ventajas de los planes.
 */
document.addEventListener('DOMContentLoaded', () => {
    const crear = (etiqueta, clase, texto) => {
        const elemento = document.createElement(etiqueta);
        if (clase) {
            elemento.className = clase;
        }
        if (texto !== undefined) {
            elemento.textContent = texto;
        }
        return elemento;
    };

    /* --- Icono: vista previa y sugerencias --------------------------------------- */

    document.querySelectorAll('[data-selector-icono]').forEach((selector) => {
        const campo = selector.querySelector('input[name="icono"]');
        const previa = selector.querySelector('[data-icono-previa]');

        const pintar = () => {
            previa.className = `icono-previa ${campo.value.trim() || 'fa-regular fa-circle'}`;
        };

        campo.addEventListener('input', pintar);

        selector.querySelectorAll('[data-icono]').forEach((boton) => {
            boton.addEventListener('click', (evento) => {
                evento.preventDefault();
                campo.value = boton.dataset.icono;
                pintar();
                selector.querySelectorAll('[data-icono]').forEach((otro) => {
                    otro.classList.toggle('icono-opcion--activo', otro === boton);
                });
            });
        });

        pintar();
    });

    /* --- Ventajas del plan --------------------------------------------------------- */

    const lista = document.querySelector('[data-caracteristicas]');

    if (!lista) {
        return;
    }

    const anadir = document.querySelector('[data-anadir-caracteristica]');
    const MAXIMO = 12;

    const crearFila = (valor = '') => {
        const fila = crear('li', 'caracteristica');

        const entrada = crear('input', 'campo__control');
        entrada.type = 'text';
        entrada.name = 'caracteristicas[]';
        entrada.maxLength = 190;
        entrada.value = valor;
        entrada.placeholder = 'Por ejemplo: sesión de 50 minutos';

        const quitar = crear('button', 'boton boton--texto boton--icono boton--pequeno');
        quitar.type = 'button';
        quitar.setAttribute('aria-label', 'Quitar esta ventaja');
        quitar.title = 'Quitar';
        const icono = crear('i', 'fa-solid fa-xmark');
        icono.setAttribute('aria-hidden', 'true');
        quitar.appendChild(icono);

        quitar.addEventListener('click', (evento) => {
            evento.preventDefault();
            fila.remove();
            actualizarBoton();
        });

        fila.append(entrada, quitar);
        return fila;
    };

    const actualizarBoton = () => {
        anadir.disabled = lista.children.length >= MAXIMO;
    };

    lista.querySelectorAll('[data-quitar-caracteristica]').forEach((boton) => {
        boton.addEventListener('click', (evento) => {
            evento.preventDefault();
            boton.closest('.caracteristica').remove();
            actualizarBoton();
        });
    });

    anadir.addEventListener('click', (evento) => {
        evento.preventDefault();

        if (lista.children.length >= MAXIMO) {
            return;
        }

        const fila = crearFila();
        lista.appendChild(fila);
        fila.querySelector('input').focus();
        actualizarBoton();
    });

    actualizarBoton();
});
