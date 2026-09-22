/*
 * Se carga de forma sincrona en el <head>, antes de pintar nada, para que el menu aparezca
 * directamente en su estado (reducido o no) sin un salto visual al cargar la pagina.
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
})();
