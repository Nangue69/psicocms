/*
 * Lista ordenable reutilizable (categorias del blog, preguntas frecuentes...).
 * En el HTML basta con:
 *   <ol data-lista-ordenable data-url-orden="..."> con filas <li data-orden-id="7" draggable="true">
 *   y, dentro de cada fila, botones [data-mover="arriba"] / [data-mover="abajo"].
 * El orden nuevo se guarda solo por AJAX y se avisa con un toast.
 */
document.addEventListener('DOMContentLoaded', () => {
    const listas = [...document.querySelectorAll('[data-lista-ordenable]')];

    if (!listas.length) {
        return;
    }

    const token = document.querySelector('meta[name="csrf-token"]').content;
    const PsicoCMS = window.PsicoCMS;

    listas.forEach((lista) => {
        let arrastrada = null;
        const ordenActual = () => [...lista.querySelectorAll('[data-orden-id]')].map((fila) => fila.dataset.ordenId);
        let ordenGuardado = ordenActual().join(',');

        const guardar = async () => {
            const orden = ordenActual();

            if (orden.join(',') === ordenGuardado) {
                return;
            }

            const datos = new FormData();
            datos.append('_method', 'PATCH');
            orden.forEach((id) => datos.append('orden[]', id));

            try {
                const respuesta = await fetch(lista.dataset.urlOrden, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': token, Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    body: datos,
                });

                if (!respuesta.ok) {
                    throw new Error(String(respuesta.status));
                }

                const resultado = await respuesta.json();
                ordenGuardado = orden.join(',');
                PsicoCMS.toast(resultado.mensaje, 'exito');
            } catch (error) {
                PsicoCMS.toast('No se ha podido guardar el orden. Recarga la página e inténtalo de nuevo.', 'error');
            }
        };

        lista.addEventListener('dragstart', (evento) => {
            arrastrada = evento.target.closest('[data-orden-id]');

            if (!arrastrada) {
                return;
            }

            arrastrada.classList.add('ordenable--arrastrando');
            evento.dataTransfer.effectAllowed = 'move';
            evento.dataTransfer.setData('text/plain', arrastrada.dataset.ordenId);
        });

        lista.addEventListener('dragover', (evento) => {
            if (!arrastrada) {
                return;
            }

            evento.preventDefault();
            const destino = evento.target.closest('[data-orden-id]');

            if (!destino || destino === arrastrada) {
                return;
            }

            const caja = destino.getBoundingClientRect();
            const despues = evento.clientY > caja.top + caja.height / 2;
            lista.insertBefore(arrastrada, despues ? destino.nextSibling : destino);
        });

        lista.addEventListener('drop', (evento) => evento.preventDefault());

        lista.addEventListener('dragend', () => {
            if (arrastrada) {
                arrastrada.classList.remove('ordenable--arrastrando');
                arrastrada = null;
                guardar();
            }
        });

        lista.addEventListener('click', (evento) => {
            const boton = evento.target.closest('[data-mover]');

            if (!boton) {
                return;
            }

            evento.preventDefault();
            const fila = boton.closest('[data-orden-id]');
            const hermana = boton.dataset.mover === 'arriba' ? fila.previousElementSibling : fila.nextElementSibling;

            if (!hermana) {
                return;
            }

            if (boton.dataset.mover === 'arriba') {
                lista.insertBefore(fila, hermana);
            } else {
                lista.insertBefore(hermana, fila);
            }

            boton.focus();
            guardar();
        });
    });
});
