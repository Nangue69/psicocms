/*
 * Ayuda: marca en el indice lateral la seccion que se esta leyendo.
 */
document.addEventListener('DOMContentLoaded', () => {
    const enlaces = [...document.querySelectorAll('[data-ayuda-enlace]')];
    const bloques = [...document.querySelectorAll('.ayuda__bloque')];

    if (!enlaces.length || !bloques.length) {
        return;
    }

    const marcar = (id) => {
        enlaces.forEach((enlace) => {
            enlace.classList.toggle('ayuda__indice--activo', enlace.getAttribute('href') === `#${id}`);
        });
    };

    const observador = new IntersectionObserver((entradas) => {
        const visible = entradas
            .filter((entrada) => entrada.isIntersecting)
            .sort((a, b) => a.boundingClientRect.top - b.boundingClientRect.top)[0];

        if (visible) {
            marcar(visible.target.id);
        }
    }, { rootMargin: '-90px 0px -70% 0px' });

    bloques.forEach((bloque) => observador.observe(bloque));
});
