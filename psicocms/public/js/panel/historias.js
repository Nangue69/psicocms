/*
 * Historia clinica: lista de archivos elegidos antes de subirlos, borrado de un adjunto ya guardado
 * y previsualizacion de las imagenes en una ventana del panel.
 */
document.addEventListener('DOMContentLoaded', () => {
    const TIPOS = ['image/jpeg', 'image/png', 'image/webp', 'application/pdf'];
    const PESO_MAXIMO = 10 * 1024 * 1024;
    const MAXIMO = 10;

    const crear = (etiqueta, clase, texto) => {
        const elemento = document.createElement(etiqueta);
        if (clase) {
            elemento.className = clase;
        }
        if (texto !== undefined) {
            elemento.textContent = texto;
        }
        return elemento;
    };

    const tamano = (bytes) => (bytes / 1048576).toFixed(2).replace('.', ',');

    /* --- Archivos elegidos para subir ------------------------------------------------ */

    const subida = document.querySelector('[data-subida-archivos]');

    if (subida) {
        const entrada = subida.querySelector('[data-entrada-archivos]');
        const lista = subida.querySelector('[data-lista-archivos]');
        const caja = subida.querySelector('.subida-archivos__caja');

        const pintar = () => {
            const archivos = [...entrada.files];
            const filas = archivos.map((archivo) => {
                const invalido = !TIPOS.includes(archivo.type) || archivo.size > PESO_MAXIMO;
                const fila = crear('li', invalido ? 'archivo archivo--error' : 'archivo');

                const icono = crear('i', archivo.type === 'application/pdf' ? 'fa-regular fa-file-pdf' : 'fa-regular fa-image');
                icono.setAttribute('aria-hidden', 'true');

                const textos = crear('span', 'archivo__textos');
                textos.append(
                    crear('span', 'archivo__nombre', archivo.name),
                    crear('span', 'archivo__detalle', invalido
                        ? (archivo.size > PESO_MAXIMO ? `${tamano(archivo.size)} MB · pesa demasiado` : 'formato no admitido')
                        : `${tamano(archivo.size)} MB`),
                );

                fila.append(icono, textos);
                return fila;
            });

            if (archivos.length > MAXIMO) {
                const aviso = crear('li', 'archivo archivo--error');
                aviso.textContent = `Has elegido ${archivos.length} archivos: sube como mucho ${MAXIMO} a la vez.`;
                filas.push(aviso);
            }

            lista.replaceChildren(...filas);
        };

        entrada.addEventListener('change', pintar);

        ['dragenter', 'dragover'].forEach((tipo) => {
            caja.addEventListener(tipo, (evento) => {
                evento.preventDefault();
                caja.classList.add('subida-archivos__caja--activa');
            });
        });

        ['dragleave', 'drop'].forEach((tipo) => {
            caja.addEventListener(tipo, (evento) => {
                evento.preventDefault();
                caja.classList.remove('subida-archivos__caja--activa');
            });
        });

        caja.addEventListener('drop', (evento) => {
            if (evento.dataTransfer.files.length) {
                entrada.files = evento.dataTransfer.files;
                pintar();
            }
        });
    }

    /* --- Quitar un archivo ya guardado ---------------------------------------------- */

    const formularioBorrado = document.querySelector('[data-formulario-eliminar-adjunto]');

    if (formularioBorrado) {
        document.querySelectorAll('[data-eliminar-adjunto]').forEach((boton) => {
            boton.addEventListener('click', (evento) => {
                evento.preventDefault();
                formularioBorrado.action = boton.dataset.eliminarAdjunto;
                formularioBorrado.dataset.confirmar = `¿Seguro que quieres eliminar «${boton.dataset.nombre}»? El archivo se borra del servidor y no se puede recuperar.`;
                formularioBorrado.requestSubmit();
            });
        });
    }

    /* --- Ver una imagen en grande ----------------------------------------------------- */

    const modal = document.getElementById('modal-adjunto');

    if (!modal) {
        return;
    }

    const imagen = modal.querySelector('[data-adjunto-imagen]');
    const descargar = modal.querySelector('[data-adjunto-descargar]');

    document.querySelectorAll('[data-previsualizar]').forEach((boton) => {
        boton.addEventListener('click', (evento) => {
            evento.preventDefault();
            const url = boton.dataset.previsualizar;
            imagen.src = url;
            imagen.alt = boton.dataset.nombre || '';
            descargar.href = `${url}?descargar=1`;
            modal.querySelector('[data-modal-titulo]').textContent = boton.dataset.nombre || 'Archivo';
            window.PsicoCMS.modales.abrir(modal);
        });
    });
});
