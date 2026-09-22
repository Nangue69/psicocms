document.addEventListener('DOMContentLoaded', () => {
    const caja = document.getElementById('caja-foto');
    const entrada = document.getElementById('foto');
    const previa = document.getElementById('foto-previa');
    const marcador = document.getElementById('foto-marcador');
    const nombreArchivo = document.getElementById('nombre-archivo');

    if (!caja || !entrada) {
        return;
    }

    const PESO_MAXIMO = 4 * 1024 * 1024;
    const TIPOS = ['image/jpeg', 'image/png', 'image/webp'];

    const mostrarError = (mensaje) => {
        nombreArchivo.textContent = mensaje;
        nombreArchivo.style.color = '#c0392b';
    };

    const mostrarArchivo = (archivo) => {
        if (!TIPOS.includes(archivo.type)) {
            mostrarError('Ese formato no vale. Usa JPG, PNG o WEBP.');
            return false;
        }

        if (archivo.size > PESO_MAXIMO) {
            mostrarError('La foto pesa más de 4 MB. Prueba con una más ligera.');
            return false;
        }

        const lector = new FileReader();

        lector.addEventListener('load', () => {
            previa.src = lector.result;
            previa.alt = 'Vista previa de tu foto';
            previa.hidden = false;

            if (marcador) {
                marcador.hidden = true;
            }
        });

        lector.readAsDataURL(archivo);

        const megas = (archivo.size / 1024 / 1024).toFixed(2);
        nombreArchivo.textContent = `${archivo.name} · ${megas} MB`;
        nombreArchivo.style.color = '';

        return true;
    };

    entrada.addEventListener('change', () => {
        const archivo = entrada.files[0];

        if (archivo && !mostrarArchivo(archivo)) {
            entrada.value = '';
        }
    });

    ['dragenter', 'dragover'].forEach((evento) => {
        caja.addEventListener(evento, (e) => {
            e.preventDefault();
            caja.classList.add('foto__caja--activa');
        });
    });

    ['dragleave', 'drop'].forEach((evento) => {
        caja.addEventListener(evento, (e) => {
            e.preventDefault();
            caja.classList.remove('foto__caja--activa');
        });
    });

    caja.addEventListener('drop', (evento) => {
        evento.preventDefault();

        const archivo = evento.dataTransfer.files[0];

        if (archivo && mostrarArchivo(archivo)) {
            entrada.files = evento.dataTransfer.files;
        }
    });
});
