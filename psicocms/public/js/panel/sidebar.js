/*
 * Menu lateral del panel:
 *   - Escritorio: el boton de la barra superior contrae/expande el menu (se recuerda).
 *   - Tablet: menu en iconos; el boton lo despliega encima del contenido.
 *   - Movil: menu oculto; el boton lo abre desde la izquierda.
 *   - Grupos desplegables (como en WordPress) que recuerdan si estaban abiertos.
 */
document.addEventListener('DOMContentLoaded', () => {
    const raiz = document.documentElement;
    const menu = document.getElementById('menu-lateral');
    const boton = document.getElementById('alternar-menu');
    const velo = document.querySelector('[data-cerrar-menu]');

    if (!menu || !boton) {
        return;
    }

    const CLAVE_CONTRAIDO = 'psicocms.menu-contraido';
    const CLAVE_GRUPOS = 'psicocms.menu-grupos';
    const movil = window.matchMedia('(max-width: 767.98px)');
    const tablet = window.matchMedia('(min-width: 768px) and (max-width: 991.98px)');

    const leer = (clave, porDefecto) => {
        try {
            const valor = localStorage.getItem(clave);
            return valor === null ? porDefecto : valor;
        } catch (error) {
            return porDefecto;
        }
    };

    const guardar = (clave, valor) => {
        try {
            localStorage.setItem(clave, valor);
        } catch (error) {
            // Sin localStorage el menu funciona igual, solo que no recuerda el estado.
        }
    };

    const esEscritorio = () => !movil.matches && !tablet.matches;
    const estaAbierto = () => raiz.classList.contains('menu-abierto');

    const aplicarEstado = () => {
        let reducido = false;

        if (tablet.matches) {
            reducido = !estaAbierto();
        } else if (esEscritorio()) {
            reducido = leer(CLAVE_CONTRAIDO, '0') === '1';
        }

        raiz.classList.toggle('menu-rail', reducido);

        const expandido = esEscritorio() ? !reducido : estaAbierto();
        boton.setAttribute('aria-expanded', String(expandido));
        boton.setAttribute('aria-label', expandido ? 'Contraer el menú' : 'Abrir el menú');
    };

    const abrirMenu = () => {
        raiz.classList.add('menu-abierto');
        aplicarEstado();
    };

    const cerrarMenu = () => {
        raiz.classList.remove('menu-abierto');
        aplicarEstado();
    };

    boton.addEventListener('click', (evento) => {
        evento.preventDefault();

        if (esEscritorio()) {
            guardar(CLAVE_CONTRAIDO, raiz.classList.contains('menu-rail') ? '0' : '1');
            aplicarEstado();
            return;
        }

        estaAbierto() ? cerrarMenu() : abrirMenu();
    });

    if (velo) {
        velo.addEventListener('click', (evento) => {
            evento.preventDefault();
            cerrarMenu();
        });
    }

    document.addEventListener('keydown', (evento) => {
        if (evento.key === 'Escape' && estaAbierto()) {
            cerrarMenu();
            boton.focus();
        }
    });

    [movil, tablet].forEach((consulta) => {
        consulta.addEventListener('change', () => {
            raiz.classList.remove('menu-abierto');
            aplicarEstado();
        });
    });

    menu.addEventListener('click', (evento) => {
        if (evento.target.closest('a') && !esEscritorio()) {
            raiz.classList.remove('menu-abierto');
        }
    });

    /* --- Grupos desplegables ------------------------------------------------ */

    let estados = {};

    try {
        estados = JSON.parse(leer(CLAVE_GRUPOS, '{}')) || {};
    } catch (error) {
        estados = {};
    }

    const pintarGrupo = (grupo, abierto) => {
        grupo.classList.toggle('menu__grupo--abierto', abierto);
        grupo.querySelector('[data-alternar-grupo]').setAttribute('aria-expanded', String(abierto));
    };

    const recordarGrupo = (clave, abierto) => {
        estados[clave] = abierto;
        guardar(CLAVE_GRUPOS, JSON.stringify(estados));
    };

    menu.querySelectorAll('[data-grupo]').forEach((grupo) => {
        const clave = grupo.dataset.grupo;
        const activo = grupo.hasAttribute('data-grupo-activo');

        // El grupo de la pagina actual siempre se muestra abierto.
        if (!activo && Object.prototype.hasOwnProperty.call(estados, clave)) {
            pintarGrupo(grupo, Boolean(estados[clave]));
        }

        grupo.querySelector('[data-alternar-grupo]').addEventListener('click', (evento) => {
            evento.preventDefault();

            if (raiz.classList.contains('menu-rail')) {
                if (esEscritorio()) {
                    guardar(CLAVE_CONTRAIDO, '0');
                    aplicarEstado();
                } else {
                    abrirMenu();
                }

                pintarGrupo(grupo, true);
                recordarGrupo(clave, true);
                return;
            }

            const abierto = !grupo.classList.contains('menu__grupo--abierto');
            pintarGrupo(grupo, abierto);
            recordarGrupo(clave, abierto);
        });
    });

    aplicarEstado();
});
