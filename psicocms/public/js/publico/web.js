/*
 * Web publica: menu del movil y marcado del enlace de la seccion que se esta viendo.
 * Nada mas: el resto es HTML y CSS.
 */
document.addEventListener('DOMContentLoaded', () => {
    /* --- Menu del movil ------------------------------------------------------- */

    const menu = document.querySelector('[data-menu-movil]');
    const abrir = document.querySelector('[data-abrir-menu]');

    if (menu && abrir) {
        const cerrar = () => {
            menu.hidden = true;
            abrir.setAttribute('aria-expanded', 'false');
            document.body.style.removeProperty('overflow');
            abrir.focus();
        };

        abrir.addEventListener('click', (evento) => {
            evento.preventDefault();
            menu.hidden = false;
            abrir.setAttribute('aria-expanded', 'true');
            document.body.style.overflow = 'hidden';
            menu.querySelector('a, button')?.focus();
        });

        menu.addEventListener('click', (evento) => {
            if (evento.target.closest('[data-cerrar-menu]') || evento.target.closest('a')) {
                cerrar();
            }
        });

        document.addEventListener('keydown', (evento) => {
            if (evento.key === 'Escape' && !menu.hidden) {
                cerrar();
            }
        });
    }

    /* --- Enlace de la seccion visible (solo en la web de una sola pagina) ------- */

    const enlaces = [...document.querySelectorAll('.navegacion__enlace[href^="#"]')];

    if (!enlaces.length || !('IntersectionObserver' in window)) {
        return;
    }

    const porAncla = new Map(enlaces.map((enlace) => [enlace.getAttribute('href').slice(1), enlace]));
    const secciones = [...porAncla.keys()]
        .map((id) => document.getElementById(id))
        .filter(Boolean);

    const observador = new IntersectionObserver((entradas) => {
        entradas.forEach((entrada) => {
            const enlace = porAncla.get(entrada.target.id);

            if (enlace) {
                enlace.classList.toggle('navegacion__enlace--activo', entrada.isIntersecting);
            }
        });
    }, { rootMargin: '-45% 0px -50% 0px' });

    secciones.forEach((seccion) => observador.observe(seccion));
});
