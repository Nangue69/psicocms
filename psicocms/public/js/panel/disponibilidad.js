/*
 * Pagina de Disponibilidad:
 *   - Recalcula la rejilla semanal en vivo al cambiar duracion, descanso o franja horaria
 *     (mismo calculo que DisponibilidadService::calcularHoras en el servidor).
 *   - Marcar huecos con clic, o arrastrando con el raton; filas y columnas completas.
 *   - Barra fija de "cambios sin guardar" y aviso antes de salir de la pagina sin guardar.
 *   - Modo vacaciones sin recargar la pagina.
 */
document.addEventListener('DOMContentLoaded', () => {
    const formulario = document.querySelector('[data-disponibilidad]');

    if (formulario) {
        iniciarRejilla(formulario);
    }

    iniciarModoVacaciones();
});

const aMinutos = (hora) => {
    const [h, m] = String(hora || '').split(':').map((parte) => parseInt(parte, 10));
    return Number.isNaN(h) || Number.isNaN(m) ? null : h * 60 + m;
};

const aHora = (minutos) => `${String(Math.floor(minutos / 60)).padStart(2, '0')}:${String(minutos % 60).padStart(2, '0')}`;

const calcularHoras = (inicio, fin, duracion, paso) => {
    const desde = aMinutos(inicio);
    const hasta = aMinutos(fin);

    if (desde === null || hasta === null || duracion <= 0 || paso <= 0) {
        return [];
    }

    const horas = [];
    for (let minuto = desde; minuto + duracion <= hasta; minuto += paso) {
        horas.push(aHora(minuto));
    }

    return horas;
};

function iniciarRejilla(formulario) {
    const dias = JSON.parse(formulario.dataset.dias);
    const guardado = JSON.parse(formulario.dataset.guardado);
    const modalidad = formulario.dataset.modalidad;

    const campoDuracion = formulario.querySelector('[data-campo-duracion]');
    const campoDescansoActivo = formulario.querySelector('[data-campo-descanso-activo]');
    const campoDescanso = formulario.querySelector('[data-campo-descanso]');
    const bloqueDescanso = formulario.querySelector('[data-bloque-descanso]');
    const campoInicio = formulario.querySelector('[data-campo-inicio]');
    const campoFin = formulario.querySelector('[data-campo-fin]');
    const rapidas = [...formulario.querySelectorAll('[data-duracion-rapida]')];
    const rejilla = formulario.querySelector('[data-rejilla]');
    const cuerpo = formulario.querySelector('[data-rejilla-cuerpo]');
    const contador = formulario.querySelector('[data-contador]');
    const resumen = formulario.querySelector('[data-resumen-ritmo]');
    const avisoRitmo = formulario.querySelector('[data-aviso-ritmo]');
    const botonGuardar = formulario.querySelector('[data-boton-guardar]');
    const barraGuardar = formulario.querySelector('[data-barra-guardar]');
    const modalSinGuardar = document.getElementById('modal-sin-guardar');

    let haCambiado = false;
    let destinoPendiente = null;

    const casillas = () => [...cuerpo.querySelectorAll('.celda__entrada')];

    const leerRitmo = () => {
        const duracion = parseInt(campoDuracion.value, 10) || 0;
        const descansoActivo = campoDescansoActivo.checked;
        const descanso = descansoActivo ? (parseInt(campoDescanso.value, 10) || 0) : 0;

        return {
            duracion,
            descansoActivo,
            descanso,
            paso: duracion + descanso,
            inicio: campoInicio.value,
            fin: campoFin.value,
        };
    };

    const marcarCambio = () => {
        haCambiado = true;
        botonGuardar.classList.add('boton--atencion');
        barraGuardar.hidden = false;
    };

    const actualizarContador = () => {
        const total = casillas().filter((casilla) => casilla.checked).length;
        contador.textContent = `${total} ${total === 1 ? 'hueco marcado' : 'huecos marcados'}`;
    };

    const crearFila = (hora, marcados) => {
        const fila = document.createElement('tr');
        const cabecera = document.createElement('th');
        cabecera.scope = 'row';

        const botonHora = document.createElement('button');
        botonHora.type = 'button';
        botonHora.className = 'rejilla__hora';
        botonHora.dataset.alternarHora = hora;
        botonHora.title = `Marcar o desmarcar las ${hora} todos los días`;
        botonHora.textContent = hora;
        cabecera.appendChild(botonHora);
        fila.appendChild(cabecera);

        Object.entries(dias).forEach(([dia, nombre]) => {
            const celda = document.createElement('td');
            const etiqueta = document.createElement('label');
            etiqueta.className = 'celda';

            const entrada = document.createElement('input');
            entrada.type = 'checkbox';
            entrada.className = 'celda__entrada';
            entrada.name = `slots[${dia}][]`;
            entrada.value = hora;
            entrada.dataset.dia = dia;
            entrada.dataset.hora = hora;
            entrada.checked = marcados.has(`${dia}|${hora}`);

            const marca = document.createElement('span');
            marca.className = 'celda__marca';
            marca.setAttribute('aria-hidden', 'true');
            const icono = document.createElement('i');
            icono.className = 'fa-solid fa-check';
            marca.appendChild(icono);

            const texto = document.createElement('span');
            texto.className = 'solo-lectores';
            texto.textContent = `${nombre} a las ${hora}`;

            etiqueta.append(entrada, marca, texto);
            celda.appendChild(etiqueta);
            fila.appendChild(celda);
        });

        return fila;
    };

    const reconstruirRejilla = (horas) => {
        const marcados = new Set(
            casillas().filter((casilla) => casilla.checked).map((casilla) => `${casilla.dataset.dia}|${casilla.dataset.hora}`)
        );

        const filas = horas.map((hora) => crearFila(hora, marcados));

        if (!filas.length) {
            const fila = document.createElement('tr');
            const celda = document.createElement('td');
            celda.colSpan = 8;
            celda.className = 'rejilla__vacia';
            celda.textContent = 'Con esta franja horaria no cabe ninguna sesión. Amplía la hora de salida o reduce la duración.';
            fila.appendChild(celda);
            filas.push(fila);
        }

        cuerpo.replaceChildren(...filas);
        actualizarContador();
    };

    const pintarResumen = (ritmo, horas) => {
        if (!horas.length) {
            resumen.textContent = 'Con esta franja horaria no cabe ninguna sesión.';
            return;
        }

        const detalle = ritmo.descanso > 0
            ? ` y empezarán cada ${ritmo.paso} minutos (${ritmo.duracion} de sesión + ${ritmo.descanso} de descanso)`
            : ', una detrás de otra';
        const muestra = horas.slice(0, 4).join(', ') + (horas.length > 4 ? '…' : '');

        resumen.textContent = `Tus citas ${modalidad} durarán ${ritmo.duracion} minutos${detalle}: ${muestra} `
            + `Caben ${horas.length} ${horas.length === 1 ? 'cita' : 'citas'} al día.`;
    };

    const ritmoCambiado = (ritmo) => ritmo.duracion !== Number(guardado.duracion)
        || ritmo.descansoActivo !== Boolean(guardado.descanso_activo)
        || (ritmo.descansoActivo && ritmo.descanso !== Number(guardado.descanso))
        || ritmo.inicio !== guardado.inicio
        || ritmo.fin !== guardado.fin;

    const actualizar = ({ esCambio = true } = {}) => {
        const ritmo = leerRitmo();

        bloqueDescanso.hidden = !ritmo.descansoActivo;
        rapidas.forEach((boton) => {
            boton.classList.toggle('duracion__rapida--activa', Number(boton.dataset.duracionRapida) === ritmo.duracion);
        });

        if (ritmo.duracion < 10) {
            return;
        }

        const horas = calcularHoras(ritmo.inicio, ritmo.fin, ritmo.duracion, ritmo.paso);
        const actuales = [...cuerpo.querySelectorAll('[data-alternar-hora]')].map((boton) => boton.dataset.alternarHora);

        if (horas.join() !== actuales.join()) {
            reconstruirRejilla(horas);
        }

        pintarResumen(ritmo, horas);
        avisoRitmo.hidden = !ritmoCambiado(ritmo);

        if (esCambio) {
            marcarCambio();
        }
    };

    [campoDuracion, campoDescanso, campoInicio, campoFin].forEach((campo) => {
        campo.addEventListener('input', () => actualizar());
    });

    campoDescansoActivo.addEventListener('change', () => actualizar());

    rapidas.forEach((boton) => {
        boton.addEventListener('click', (evento) => {
            evento.preventDefault();
            campoDuracion.value = boton.dataset.duracionRapida;
            actualizar();
        });
    });

    /* --- Marcar casillas ------------------------------------------------------ */

    let arrastrando = false;
    let modoArrastre = true;
    let ignorarClic = false;

    rejilla.addEventListener('pointerdown', (evento) => {
        const etiqueta = evento.target.closest('.celda');

        if (!etiqueta || evento.pointerType !== 'mouse' || evento.button !== 0) {
            return;
        }

        evento.preventDefault();
        const entrada = etiqueta.querySelector('.celda__entrada');
        arrastrando = true;
        ignorarClic = true;
        modoArrastre = !entrada.checked;
        entrada.checked = modoArrastre;
        entrada.focus({ preventScroll: true });
        actualizarContador();
        marcarCambio();
    });

    rejilla.addEventListener('pointerover', (evento) => {
        if (!arrastrando) {
            return;
        }

        const etiqueta = evento.target.closest('.celda');

        if (etiqueta) {
            const entrada = etiqueta.querySelector('.celda__entrada');

            if (entrada.checked !== modoArrastre) {
                entrada.checked = modoArrastre;
                actualizarContador();
            }
        }
    });

    document.addEventListener('pointerup', () => {
        arrastrando = false;
    });

    // El clic del raton ya se ha gestionado en pointerdown: se anula el de la etiqueta para no desmarcar.
    rejilla.addEventListener('click', (evento) => {
        if (ignorarClic && evento.target.closest('.celda') && !evento.target.matches('.celda__entrada')) {
            evento.preventDefault();
            ignorarClic = false;
        }
    });

    rejilla.addEventListener('change', (evento) => {
        if (evento.target.matches('.celda__entrada')) {
            actualizarContador();
            marcarCambio();
        }
    });

    const alternarGrupo = (lista) => {
        if (!lista.length) {
            return;
        }

        const marcar = lista.some((casilla) => !casilla.checked);
        lista.forEach((casilla) => {
            casilla.checked = marcar;
        });
        actualizarContador();
        marcarCambio();
    };

    rejilla.addEventListener('click', (evento) => {
        const botonDia = evento.target.closest('[data-alternar-dia]');
        const botonHora = evento.target.closest('[data-alternar-hora]');

        if (botonDia) {
            evento.preventDefault();
            alternarGrupo(casillas().filter((casilla) => casilla.dataset.dia === botonDia.dataset.alternarDia));
        } else if (botonHora) {
            evento.preventDefault();
            alternarGrupo(casillas().filter((casilla) => casilla.dataset.hora === botonHora.dataset.alternarHora));
        }
    });

    formulario.querySelectorAll('[data-accion-rejilla]').forEach((boton) => {
        boton.addEventListener('click', (evento) => {
            evento.preventDefault();
            const accion = boton.dataset.accionRejilla;
            const todas = casillas();

            if (accion === 'todo' || accion === 'limpiar') {
                todas.forEach((casilla) => {
                    casilla.checked = accion === 'todo';
                });
            }

            if (accion === 'copiar-lunes') {
                const lunes = new Set(todas.filter((c) => c.dataset.dia === '1' && c.checked).map((c) => c.dataset.hora));
                todas.filter((c) => c.dataset.dia !== '1').forEach((casilla) => {
                    casilla.checked = lunes.has(casilla.dataset.hora);
                });

                if (window.PsicoCMS && window.PsicoCMS.toast) {
                    window.PsicoCMS.toast('Horario del lunes copiado al resto de días. Recuerda guardar.', 'info');
                }
            }

            actualizarContador();
            marcarCambio();
        });
    });

    /* --- Cambios sin guardar --------------------------------------------------- */

    formulario.addEventListener('submit', () => {
        haCambiado = false;
    });

    // Cualquier enlace que saque de la pagina (pestanas, menu...) pregunta antes si hay cambios.
    document.addEventListener('click', (evento) => {
        const enlace = evento.target.closest('a[href]');

        if (!haCambiado || !enlace || evento.defaultPrevented || enlace.target === '_blank'
            || enlace.hasAttribute('data-descartar-cambios') || evento.button !== 0
            || evento.ctrlKey || evento.metaKey || evento.shiftKey) {
            return;
        }

        const destino = enlace.getAttribute('href') || '';

        if (destino.startsWith('#') || destino.startsWith('tel:') || destino.startsWith('mailto:')) {
            return;
        }

        evento.preventDefault();
        destinoPendiente = enlace.href;
        window.PsicoCMS.modales.abrir(modalSinGuardar);
    });

    modalSinGuardar.querySelector('[data-salir-sin-guardar]').addEventListener('click', (evento) => {
        evento.preventDefault();
        haCambiado = false;
        window.location.href = destinoPendiente || window.location.href;
    });

    modalSinGuardar.querySelector('[data-guardar-y-salir]').addEventListener('click', (evento) => {
        evento.preventDefault();
        window.PsicoCMS.modales.cerrar();
        formulario.requestSubmit();
    });

    actualizar({ esCambio: false });
}

function iniciarModoVacaciones() {
    const formulario = document.querySelector('[data-formulario-modo-vacaciones]');
    const interruptor = document.querySelector('[data-interruptor-modo-vacaciones]');
    const campoVuelta = document.querySelector('[data-campo-vuelta]');
    const estado = document.querySelector('[data-estado-modo-vacaciones]');

    if (!formulario || !interruptor) {
        return;
    }

    const pintarEstado = (datos) => {
        const insignia = document.createElement('span');
        insignia.className = `badge badge--${datos.activo ? 'aviso' : 'exito'}`;

        const icono = document.createElement('i');
        icono.className = datos.activo ? 'fa-solid fa-pause' : 'fa-solid fa-play';
        icono.setAttribute('aria-hidden', 'true');

        insignia.append(icono, document.createTextNode(` ${datos.estado}`));
        estado.replaceChildren(insignia);

        document.querySelectorAll('[data-aviso-modo-vacaciones]').forEach((aviso) => {
            aviso.hidden = !datos.activo;
        });
        document.querySelectorAll('[data-aviso-modo-vacaciones-texto]').forEach((texto) => {
            texto.textContent = datos.aviso;
        });

        if (campoVuelta) {
            campoVuelta.value = datos.hasta || '';
        }
    };

    const enviar = async ({ desdeInterruptor = false } = {}) => {
        const token = document.querySelector('meta[name="csrf-token"]').content;
        // Se leen los datos ANTES de desactivar: un campo desactivado no viaja en el formulario.
        const datosFormulario = new FormData(formulario);
        interruptor.disabled = true;

        try {
            const respuesta = await fetch(formulario.action, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': token, Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: datosFormulario,
            });

            if (respuesta.status === 422) {
                const errores = await respuesta.json();
                const primero = Object.values(errores.errors || {})[0];
                window.PsicoCMS.toast(primero ? primero[0] : 'Revisa la fecha de vuelta.', 'error');
                return;
            }

            if (!respuesta.ok) {
                throw new Error(String(respuesta.status));
            }

            const datos = await respuesta.json();
            pintarEstado(datos);
            window.PsicoCMS.toast(datos.mensaje, datos.activo ? 'atencion' : 'exito');
        } catch (error) {
            if (desdeInterruptor) {
                interruptor.checked = !interruptor.checked;
            }
            window.PsicoCMS.toast('No se ha podido cambiar el modo vacaciones. Inténtalo de nuevo.', 'error');
        } finally {
            interruptor.disabled = false;
        }
    };

    formulario.addEventListener('submit', (evento) => {
        evento.preventDefault();
        enviar();
    });

    interruptor.addEventListener('change', () => enviar({ desdeInterruptor: true }));

    if (campoVuelta) {
        campoVuelta.addEventListener('change', () => {
            // Si el modo ya esta activo, se guarda la nueva fecha; si no, se usara al activarlo.
            if (interruptor.checked) {
                enviar();
            }
        });
    }
}
