document.addEventListener('DOMContentLoaded', () => {
    const formulario = document.getElementById('formulario-bd');
    const botonProbar = document.getElementById('probar-conexion');
    const botonContinuar = document.getElementById('boton-continuar');
    const resultado = document.getElementById('resultado-conexion');
    const icono = document.getElementById('resultado-icono');
    const texto = document.getElementById('resultado-texto');
    const bloqueVaciar = document.getElementById('bloque-vaciar');

    if (!formulario || !botonProbar) {
        return;
    }

    const token = document.querySelector('meta[name="csrf-token"]').content;

    const mostrarResultado = (tipo, mensaje, claseIcono, girando = false) => {
        resultado.className = `aviso resultado resultado--visible aviso--${tipo}`;
        icono.className = `aviso__icono ${claseIcono}${girando ? ' girando' : ''}`;
        texto.textContent = mensaje;
    };

    botonProbar.addEventListener('click', async (evento) => {
        evento.preventDefault();

        botonProbar.disabled = true;
        mostrarResultado('info', 'Comprobando la conexión…', 'fa-solid fa-circle-notch', true);

        const datos = new FormData(formulario);

        try {
            const respuesta = await fetch(formulario.dataset.urlPrueba || '/instalacion/probar-conexion', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'X-Requested-With': 'XMLHttpRequest',
                    Accept: 'application/json',
                },
                body: datos,
            });

            if (respuesta.status === 422) {
                const errores = await respuesta.json();
                const primero = Object.values(errores.errors ?? {})[0];
                mostrarResultado('error', primero ? primero[0] : 'Revisa los datos del formulario.', 'fa-solid fa-circle-exclamation');
                return;
            }

            const cuerpo = await respuesta.json();

            if (bloqueVaciar && cuerpo.ok) {
                bloqueVaciar.hidden = !(cuerpo.tablas > 0);
            }

            cuerpo.ok
                ? mostrarResultado('exito', cuerpo.mensaje, 'fa-solid fa-circle-check')
                : mostrarResultado('error', cuerpo.mensaje, 'fa-solid fa-circle-exclamation');
        } catch (error) {
            mostrarResultado('error', 'No se ha podido contactar con el servidor. Inténtalo otra vez.', 'fa-solid fa-circle-exclamation');
        } finally {
            botonProbar.disabled = false;
        }
    });

    formulario.addEventListener('submit', () => {
        botonContinuar.disabled = true;

        const etiqueta = document.createElement('span');
        etiqueta.textContent = 'Preparando la base de datos…';

        const rueda = document.createElement('i');
        rueda.className = 'fa-solid fa-circle-notch girando';

        botonContinuar.replaceChildren(rueda, etiqueta);
    });
});
