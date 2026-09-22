document.addEventListener('DOMContentLoaded', () => {
    const marcarSeleccion = (selector, claseElegido) => {
        const tarjetas = document.querySelectorAll(selector);

        tarjetas.forEach((tarjeta) => {
            const radio = tarjeta.querySelector('input[type="radio"]');

            if (!radio) {
                return;
            }

            radio.addEventListener('change', () => {
                tarjetas.forEach((otra) => otra.classList.remove(claseElegido));

                if (radio.checked) {
                    tarjeta.classList.add(claseElegido);
                }
            });
        });
    };

    marcarSeleccion('[data-tema]', 'tema--elegido');
    marcarSeleccion('[data-modo]', 'modo--elegido');

    const formulario = document.getElementById('formulario-tema');
    const boton = document.getElementById('boton-finalizar');

    if (formulario && boton) {
        formulario.addEventListener('submit', () => {
            boton.disabled = true;

            const rueda = document.createElement('i');
            rueda.className = 'fa-solid fa-circle-notch girando';

            const etiqueta = document.createElement('span');
            etiqueta.textContent = 'Creando tu PsicoCMS…';

            boton.replaceChildren(rueda, etiqueta);
        });
    }
});
