/*
 * Componente <x-panel.subida-imagen>: previsualizacion, arrastrar y soltar y validacion
 * de tipo y peso antes de enviar (el servidor vuelve a validarlo todo).
 */
document.addEventListener('DOMContentLoaded', () => {
    const TIPOS = ['image/jpeg', 'image/png', 'image/webp'];

    document.querySelectorAll('[data-subida-imagen]').forEach((componente) => {
        const caja = componente.querySelector('[data-subida-caja]');
        const entrada = componente.querySelector('[data-subida-entrada]');
        const previa = componente.querySelector('[data-subida-previa]');
        const marcador = componente.querySelector('[data-subida-marcador]');
        const archivo = componente.querySelector('[data-subida-archivo]');
        const pesoMaximo = parseFloat(componente.dataset.maxMb || '4') * 1024 * 1024;

        if (!caja || !entrada || !previa) {
            return;
        }

        const mostrarError = (mensaje) => {
            archivo.textContent = mensaje;
            archivo.classList.add('subida-imagen__archivo--error');
        };

        const mostrar = (fichero) => {
            if (!TIPOS.includes(fichero.type)) {
                mostrarError('Ese formato no vale. Usa una imagen JPG, PNG o WEBP.');
                return false;
            }

            if (fichero.size > pesoMaximo) {
                mostrarError(`La imagen pesa más de ${componente.dataset.maxMb || 4} MB. Prueba con una más ligera.`);
                return false;
            }

            const lector = new FileReader();

            lector.addEventListener('load', () => {
                previa.src = lector.result;
                previa.alt = 'Vista previa de la imagen elegida';
                previa.hidden = false;

                if (marcador) {
                    marcador.hidden = true;
                }
            });

            lector.readAsDataURL(fichero);

            archivo.classList.remove('subida-imagen__archivo--error');
            archivo.textContent = `${fichero.name} · ${(fichero.size / 1024 / 1024).toFixed(2)} MB`;

            return true;
        };

        entrada.addEventListener('change', () => {
            const fichero = entrada.files[0];

            if (fichero && !mostrar(fichero)) {
                entrada.value = '';
            }
        });

        ['dragenter', 'dragover'].forEach((tipo) => {
            caja.addEventListener(tipo, (evento) => {
                evento.preventDefault();
                caja.classList.add('subida-imagen__caja--activa');
            });
        });

        ['dragleave', 'drop'].forEach((tipo) => {
            caja.addEventListener(tipo, (evento) => {
                evento.preventDefault();
                caja.classList.remove('subida-imagen__caja--activa');
            });
        });

        caja.addEventListener('drop', (evento) => {
            const fichero = evento.dataTransfer.files[0];

            if (fichero && mostrar(fichero)) {
                entrada.files = evento.dataTransfer.files;
            }
        });
    });
});
