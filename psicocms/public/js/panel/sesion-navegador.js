/*
 * Cierra la sesion al volver a abrir el navegador si NO se marco "Mantener la sesion iniciada".
 *
 * Por que hace falta: Edge, Chrome y Firefox pueden seguir funcionando en segundo plano o
 * restaurar la sesion al reabrirse, y entonces conservan la cookie de sesion aunque parezca
 * que se han cerrado. El servidor no puede distinguirlo, asi que se detecta aqui:
 *   - Cada pestana del panel guarda una marca en sessionStorage (se borra al cerrar la pestana).
 *   - Una pagina sin marca pregunta por BroadcastChannel si hay otra pestana del panel abierta.
 *   - Si nadie contesta, es que el navegador se cerro: se cierra la sesion en el servidor.
 */
(() => {
    const meta = document.querySelector('meta[name="psicocms-sesion"]');

    if (!meta || meta.dataset.recordada === '1') {
        return;
    }

    const raiz = document.documentElement;
    const MARCA = 'psicocms.pestana-del-panel';
    const PREGUNTA = 'hay-alguna-pestana-del-panel';
    const RESPUESTA = 'aqui-hay-una';
    const ESPERA_MS = 600;

    const tieneMarca = () => {
        try {
            return sessionStorage.getItem(MARCA) === '1';
        } catch (error) {
            return true;
        }
    };

    const ponerMarca = () => {
        try {
            sessionStorage.setItem(MARCA, '1');
        } catch (error) {
            // Sin sessionStorage no se puede comprobar nada: se deja pasar.
        }
    };

    const canal = 'BroadcastChannel' in window ? new BroadcastChannel('psicocms-sesion') : null;

    const responderAOtrasPestanas = () => {
        if (!canal) {
            return;
        }

        canal.addEventListener('message', (evento) => {
            if (evento.data === PREGUNTA) {
                canal.postMessage(RESPUESTA);
            }
        });
    };

    if (meta.dataset.nueva === '1' || tieneMarca()) {
        ponerMarca();
        responderAOtrasPestanas();
        return;
    }

    if (!canal) {
        ponerMarca();
        return;
    }

    raiz.style.visibility = 'hidden';

    const cerrarSesion = () => {
        const formulario = document.createElement('form');
        formulario.method = 'POST';
        formulario.action = meta.dataset.urlSalir;

        [['_token', meta.dataset.token], ['motivo', 'navegador_cerrado']].forEach(([nombre, valor]) => {
            const campo = document.createElement('input');
            campo.type = 'hidden';
            campo.name = nombre;
            campo.value = valor;
            formulario.appendChild(campo);
        });

        document.body.appendChild(formulario);
        formulario.submit();
    };

    let confirmada = false;

    const alRecibirRespuesta = (evento) => {
        if (evento.data !== RESPUESTA || confirmada) {
            return;
        }

        confirmada = true;
        canal.removeEventListener('message', alRecibirRespuesta);
        ponerMarca();
        responderAOtrasPestanas();
        raiz.style.visibility = '';
    };

    canal.addEventListener('message', alRecibirRespuesta);
    canal.postMessage(PREGUNTA);

    setTimeout(() => {
        if (confirmada) {
            return;
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', cerrarSesion);
        } else {
            cerrarSesion();
        }
    }, ESPERA_MS);
})();
