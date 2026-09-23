/*
 * Se carga de forma sincrona en el <head>, antes de pintar nada, para que el panel aparezca
 * directamente con su aspecto (menu reducido, tema y color) sin un salto visual al cargar.
 *
 * El servidor ya escribe data-tema y data-color leyendolos de la base de datos; esta copia en
 * localStorage cubre las paginas que no los traen todavia, como el acceso.
 */
(() => {
    const raiz = document.documentElement;
    const tablet = window.matchMedia('(min-width: 768px) and (max-width: 991.98px)').matches;
    const escritorio = window.matchMedia('(min-width: 992px)').matches;

    let contraido = false;

    try {
        contraido = localStorage.getItem('psicocms.menu-contraido') === '1';
    } catch (error) {
        contraido = false;
    }

    if (tablet || (escritorio && contraido)) {
        raiz.classList.add('menu-rail');
    }

    const guardado = (clave) => {
        try {
            return localStorage.getItem(clave);
        } catch (error) {
            return null;
        }
    };

    const aplicar = (atributo, clave, valores) => {
        const servidor = raiz.getAttribute(atributo);

        if (servidor) {
            try {
                localStorage.setItem(clave, servidor);
            } catch (error) {
                // Navegar en privado no debe romper nada: el atributo del servidor ya es correcto.
            }

            return;
        }

        const preferido = guardado(clave);

        if (preferido && valores.includes(preferido)) {
            raiz.setAttribute(atributo, preferido);
        }
    };

    aplicar('data-tema', 'psicocms.tema', ['claro', 'oscuro']);
    aplicar('data-color', 'psicocms.color',
        ['azul', 'salvia', 'lavanda', 'terracota', 'turquesa', 'ciruela', 'ocre', 'grafito']);
})();
