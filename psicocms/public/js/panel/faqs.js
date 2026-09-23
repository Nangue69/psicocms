/*
 * Preguntas frecuentes: el interruptor de cada fila muestra u oculta la pregunta en la web
 * sin recargar. El orden lo lleva ordenable.js.
 */
document.addEventListener('DOMContentLoaded', () => {
    const interruptores = [...document.querySelectorAll('[data-activa]')];

    if (!interruptores.length) {
        return;
    }

    const token = document.querySelector('meta[name="csrf-token"]').content;
    const PsicoCMS = window.PsicoCMS;

    interruptores.forEach((entrada) => {
        entrada.addEventListener('change', async () => {
            const fila = entrada.closest('[data-orden-id]');
            entrada.disabled = true;

            const datos = new FormData();
            datos.append('_method', 'PATCH');

            try {
                const respuesta = await fetch(entrada.dataset.activa, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': token, Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    body: datos,
                });

                if (!respuesta.ok) {
                    throw new Error(String(respuesta.status));
                }

                const resultado = await respuesta.json();
                entrada.checked = resultado.activa;

                if (fila) {
                    fila.classList.toggle('faq--oculta', !resultado.activa);
                }

                PsicoCMS.toast(resultado.mensaje, 'exito');
            } catch (error) {
                entrada.checked = !entrada.checked;
                PsicoCMS.toast('No se ha podido cambiar. Inténtalo de nuevo.', 'error');
            } finally {
                entrada.disabled = false;
            }
        });
    });
});
