/*
 * Temas: la vista previa se abre en el modo que este elegido en esa tarjeta
 * (una sola pagina o varias), sin tener que activarlo antes.
 */
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-tema]').forEach((tarjeta) => {
        const enlace = tarjeta.querySelector('[data-vista-previa]');
        const modos = [...tarjeta.querySelectorAll('[data-modo]')];

        if (!enlace || !modos.length) {
            return;
        }

        const actualizar = () => {
            const elegido = modos.find((opcion) => opcion.checked);
            const direccion = new URL(enlace.dataset.vistaPrevia, window.location.origin);

            if (elegido) {
                direccion.searchParams.set('modo', elegido.value);
            }

            enlace.href = direccion.toString();
        };

        modos.forEach((opcion) => opcion.addEventListener('change', actualizar));
        actualizar();
    });
});
