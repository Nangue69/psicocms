/*
 * Web publica: menu del movil, marcado del enlace de la seccion que se esta viendo
 * y el boton de copiar el enlace de un articulo. Nada mas: el resto es HTML y CSS.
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

    const enlaces = [...document.querySelectorAll('.navegacion__enlace')]
        .filter((enlace) => {
            const destino = new URL(enlace.href, window.location.href);

            return destino.hash && destino.pathname === window.location.pathname;
        });

    if (enlaces.length && 'IntersectionObserver' in window) {
        const porAncla = new Map(enlaces.map((enlace) => [new URL(enlace.href).hash.slice(1), enlace]));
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
    }

    /* --- Copiar el enlace del articulo ----------------------------------------- */

    const copiar = document.querySelector('[data-copiar-enlace]');
    const avisoCopiado = document.querySelector('[data-copiado]');

    const avisar = (texto) => {
        if (!avisoCopiado) {
            return;
        }

        avisoCopiado.textContent = texto;
        avisoCopiado.hidden = false;
        setTimeout(() => {
            avisoCopiado.hidden = true;
        }, 3000);
    };

    /* El portapapeles moderno solo existe en sitios seguros; si no, se copia por seleccion */
    const copiarAlPortapapeles = async (texto) => {
        try {
            await navigator.clipboard.writeText(texto);

            return true;
        } catch (error) {
            const campo = document.createElement('textarea');

            campo.value = texto;
            campo.setAttribute('readonly', '');
            campo.style.position = 'fixed';
            campo.style.opacity = '0';
            document.body.appendChild(campo);
            campo.select();

            let copiado = false;

            try {
                copiado = document.execCommand('copy');
            } catch (fallo) {
                copiado = false;
            }

            document.body.removeChild(campo);

            return copiado;
        }
    };

    if (copiar) {
        copiar.addEventListener('click', async (evento) => {
            evento.preventDefault();

            if (!(await copiarAlPortapapeles(copiar.dataset.enlace))) {
                avisar('No hemos podido copiarlo. Copia el enlace de la barra del navegador.');

                return;
            }

            avisar('Enlace copiado');
        });
    }
});
