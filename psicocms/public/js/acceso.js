document.addEventListener('DOMContentLoaded', () => {
    const formulario = document.getElementById('formulario-acceso');
    const boton = document.getElementById('boton-entrar');
    const password = document.getElementById('password');
    const botonVer = document.getElementById('ver-password');
    const telefono = document.getElementById('telefono');
    const aviso = document.getElementById('aviso-acceso');
    const textoAviso = document.getElementById('texto-acceso');

    const crearIcono = (clases) => {
        const icono = document.createElement('i');
        icono.className = clases;
        return icono;
    };

    const crearTexto = (texto) => {
        const span = document.createElement('span');
        span.textContent = texto;
        return span;
    };

    if (botonVer && password) {
        botonVer.addEventListener('click', (evento) => {
            evento.preventDefault();

            const mostrar = password.type === 'password';
            password.type = mostrar ? 'text' : 'password';

            botonVer.setAttribute('aria-pressed', String(mostrar));
            botonVer.setAttribute('aria-label', mostrar ? 'Ocultar la contraseña' : 'Mostrar la contraseña');
            botonVer.replaceChildren(crearIcono(mostrar ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye'));

            password.focus();
        });
    }

    if (telefono) {
        telefono.addEventListener('input', () => {
            const limpio = telefono.value.replace(/[^\d+\s]/g, '');

            if (limpio !== telefono.value) {
                telefono.value = limpio;
            }
        });
    }

    const bloquearDurante = (segundos) => {
        let restantes = segundos;
        boton.disabled = true;

        const pintar = () => {
            textoAviso.textContent = `Has hecho demasiados intentos. Por seguridad, espera ${restantes} segundos antes de volver a probar.`;
            boton.replaceChildren(crearIcono('fa-solid fa-hourglass-half'), crearTexto(`Espera ${restantes} s`));
        };

        pintar();

        const intervalo = setInterval(() => {
            restantes -= 1;

            if (restantes > 0) {
                pintar();
                return;
            }

            clearInterval(intervalo);
            boton.disabled = false;
            boton.replaceChildren(crearIcono('fa-solid fa-right-to-bracket'), crearTexto('Entrar'));
            textoAviso.textContent = 'Ya puedes volver a intentarlo.';
            aviso.classList.remove('acceso__aviso--error');
            aviso.classList.add('acceso__aviso--atencion');
        }, 1000);
    };

    if (aviso && aviso.dataset.bloqueo && boton && textoAviso) {
        const segundos = parseInt(aviso.dataset.bloqueo, 10);

        if (segundos > 0) {
            bloquearDurante(segundos);
        }
    }

    if (formulario && boton) {
        formulario.addEventListener('submit', (evento) => {
            if (boton.disabled) {
                evento.preventDefault();
                return;
            }

            boton.disabled = true;
            boton.replaceChildren(crearIcono('fa-solid fa-circle-notch girando'), crearTexto('Comprobando…'));
        });
    }
});
