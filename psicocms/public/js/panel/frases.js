/*
 * Frases publicas: el boton «Original» devuelve el campo a su texto de fabrica
 * y se desactiva mientras el texto ya sea el original.
 */
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-frase]').forEach((frase) => {
        const campo = frase.querySelector('input');
        const boton = frase.querySelector('[data-restaurar-frase]');
        const aviso = frase.querySelector('[data-original-texto]');

        if (!campo || !boton) {
            return;
        }

        const refrescar = () => {
            const esOriginal = campo.value.trim() === campo.dataset.original;

            boton.disabled = esOriginal;

            if (aviso) {
                aviso.hidden = esOriginal;
            }
        };

        boton.addEventListener('click', (evento) => {
            evento.preventDefault();
            campo.value = campo.dataset.original;
            refrescar();
            campo.focus();
        });

        campo.addEventListener('input', refrescar);
        refrescar();
    });
});
