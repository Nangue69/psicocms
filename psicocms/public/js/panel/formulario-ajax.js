/*
 * Formularios que guardan sin recargar la pagina.
 * Basta con marcar el formulario: <form method="POST" data-formulario-ajax>
 * El servidor responde {mensaje} y, si algo no vale, un 422 con los errores por campo.
 * Si el navegador no puede enviarlo por AJAX, el formulario se envia como siempre.
 */
document.addEventListener('DOMContentLoaded', () => {
    const formularios = [...document.querySelectorAll('[data-formulario-ajax]')];

    if (!formularios.length) {
        return;
    }

    const token = document.querySelector('meta[name="csrf-token"]').content;
    const PsicoCMS = window.PsicoCMS;

    const limpiarErrores = (formulario) => {
        formulario.querySelectorAll('[data-error-de]').forEach((error) => error.remove());
        formulario.querySelectorAll('.campo__control--error').forEach((control) => {
            control.classList.remove('campo__control--error');
            control.removeAttribute('aria-invalid');
        });
    };

    const pintarError = (formulario, campo, mensaje) => {
        const control = formulario.querySelector(`[name="${campo}"], [name="${campo}[]"]`);
        const contenedor = control ? control.closest('.campo') : null;

        if (control) {
            control.classList.add('campo__control--error');
            control.setAttribute('aria-invalid', 'true');
        }

        const aviso = document.createElement('p');
        aviso.className = 'campo__error';
        aviso.dataset.errorDe = campo;

        const icono = document.createElement('i');
        icono.className = 'fa-solid fa-circle-exclamation';
        icono.setAttribute('aria-hidden', 'true');
        aviso.append(icono, document.createTextNode(` ${mensaje}`));

        (contenedor || formulario).appendChild(aviso);
    };

    formularios.forEach((formulario) => {
        formulario.addEventListener('submit', async (evento) => {
            evento.preventDefault();
            limpiarErrores(formulario);

            const boton = formulario.querySelector('[type="submit"]');
            const datos = new FormData(formulario);
            datos.append('_method', formulario.dataset.metodo || 'PUT');

            if (boton) {
                boton.disabled = true;
            }

            try {
                const respuesta = await fetch(formulario.action, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': token, Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    body: datos,
                });

                const resultado = await respuesta.json().catch(() => null);

                if (respuesta.status === 422 && resultado && resultado.errors) {
                    Object.entries(resultado.errors).forEach(([campo, mensajes]) => {
                        pintarError(formulario, campo, mensajes[0]);
                    });
                    PsicoCMS.toast('Revisa los campos marcados en rojo.', 'error');
                    formulario.querySelector('.campo__control--error')?.focus();
                    return;
                }

                if (!respuesta.ok) {
                    throw new Error(String(respuesta.status));
                }

                PsicoCMS.toast((resultado && resultado.mensaje) || 'Cambios guardados.', 'exito');
                formulario.dispatchEvent(new CustomEvent('formulario:guardado', { detail: resultado }));
            } catch (error) {
                PsicoCMS.toast('No se ha podido guardar. Revisa tu conexión e inténtalo de nuevo.', 'error');
            } finally {
                if (boton) {
                    boton.disabled = false;
                }
            }
        });
    });
});
