/*
 * Listado de citas: cambio rapido de estado desde la propia tabla, sin recargar.
 */
document.addEventListener('DOMContentLoaded', () => {
    const token = document.querySelector('meta[name="csrf-token"]').content;

    document.querySelectorAll('[data-cambiar-estado]').forEach((selector) => {
        selector.addEventListener('change', async () => {
            const anterior = selector.dataset.estadoActual;
            const datos = new FormData();
            datos.append('_method', 'PATCH');
            datos.append('estado', selector.value);

            selector.disabled = true;

            try {
                const respuesta = await fetch(selector.dataset.cambiarEstado, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': token, Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    body: datos,
                });

                if (!respuesta.ok) {
                    throw new Error(String(respuesta.status));
                }

                const resultado = await respuesta.json();
                selector.dataset.estadoActual = resultado.estado;
                selector.className = `selector-estado selector-estado--${resultado.estado}`;

                const fila = selector.closest('tr');
                if (fila) {
                    fila.classList.toggle('citas__fila--cancelada', resultado.estado === 'cancelada');
                }

                window.PsicoCMS.toast(resultado.mensaje, 'exito');
            } catch (error) {
                selector.value = anterior;
                window.PsicoCMS.toast('No se ha podido cambiar el estado. Inténtalo de nuevo.', 'error');
            } finally {
                selector.disabled = false;
            }
        });
    });
});
