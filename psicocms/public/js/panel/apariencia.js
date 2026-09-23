/*
 * Apariencia del panel: al elegir tema o color se ve el cambio al momento y se guarda
 * en la cuenta. El <html> lleva data-tema y data-color; el CSS hace el resto.
 */
document.addEventListener('DOMContentLoaded', () => {
    const formulario = document.querySelector('[data-apariencia]');

    if (!formulario) {
        return;
    }

    const raiz = document.documentElement;
    const token = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

    const recordar = (clave, valor) => {
        try {
            localStorage.setItem(clave, valor);
        } catch (error) {
            // Sin almacenamiento (ventana privada) el atributo del servidor sigue mandando.
        }
    };

    const elegido = (nombre) => formulario.querySelector(`input[name="${nombre}"]:checked`)?.value ?? null;

    const guardar = async () => {
        const datos = new FormData(formulario);

        try {
            const respuesta = await fetch(formulario.action, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': token, 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' },
                body: datos,
            });

            if (!respuesta.ok) {
                throw new Error(respuesta.status);
            }

            window.PsicoCMS?.toast('Apariencia guardada.', 'exito');
        } catch (error) {
            window.PsicoCMS?.toast('No hemos podido guardar la apariencia. Inténtalo otra vez.', 'error');
        }
    };

    const aplicar = () => {
        const tema = elegido('tema');
        const color = elegido('color');

        if (tema) {
            raiz.setAttribute('data-tema', tema);
            recordar('psicocms.tema', tema);
        }

        if (color) {
            raiz.setAttribute('data-color', color);
            recordar('psicocms.color', color);
        }

        guardar();
    };

    formulario.addEventListener('change', (evento) => {
        if (evento.target.matches('[data-opcion-tema], [data-opcion-color]')) {
            aplicar();
        }
    });

    formulario.addEventListener('submit', (evento) => {
        evento.preventDefault();
        aplicar();
    });
});
