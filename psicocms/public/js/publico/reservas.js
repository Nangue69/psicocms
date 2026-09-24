/*
 * Reserva de cita en tres pasos, sin recargar la pagina.
 * El calendario se pinta aqui con document.createElement; los huecos y los dias
 * bloqueados los decide siempre el servidor.
 */
document.addEventListener('DOMContentLoaded', () => {
    const formulario = document.querySelector('[data-reserva]');

    if (!formulario) {
        return;
    }

    const token = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
    const pasos = [...formulario.querySelectorAll('[data-paso]')];
    const dias = formulario.querySelector('[data-dias]');
    const mesActual = formulario.querySelector('[data-mes-actual]');
    const anterior = formulario.querySelector('[data-mes-anterior]');
    const siguiente = formulario.querySelector('[data-mes-siguiente]');
    const horas = formulario.querySelector('[data-horas]');
    const horasLista = formulario.querySelector('[data-horas-lista]');
    const horasTitulo = formulario.querySelector('[data-horas-titulo]');
    const campoFecha = formulario.querySelector('[data-campo-fecha]');
    const campoHora = formulario.querySelector('[data-campo-hora]');
    const resumen = formulario.querySelector('[data-resumen]');
    const avisoGeneral = formulario.querySelector('[data-error-general]');
    const enviar = formulario.querySelector('[data-enviar]');
    const enviarTexto = formulario.querySelector('[data-enviar-texto]');

    const estado = { modalidad: null, mes: null, fecha: null, hora: null, duracion: null, limite: null };

    const MOTIVOS = {
        modo_vacaciones: 'De vacaciones',
        periodo_vacaciones: 'De vacaciones',
        sin_disponibilidad: 'Sin consulta',
        completo: 'Todo ocupado',
        pasado: 'Ya ha pasado',
        ocupado: 'Ocupado',
    };

    /* --- Utilidades ----------------------------------------------------------- */

    const vaciar = (elemento) => {
        while (elemento.firstChild) {
            elemento.removeChild(elemento.firstChild);
        }
    };

    const abrirPaso = (numero) => {
        pasos.forEach((paso) => {
            const suyo = Number(paso.dataset.paso);
            const abierto = suyo <= numero;

            paso.classList.toggle('paso--bloqueado', !abierto);

            if (abierto) {
                paso.removeAttribute('data-bloqueado');
            } else {
                paso.setAttribute('data-bloqueado', '');
            }
        });
    };

    const mostrarError = (campo, mensaje) => {
        const hueco = formulario.querySelector(`[data-error="${campo}"]`);

        if (!hueco) {
            return;
        }

        hueco.textContent = mensaje ?? '';
        hueco.hidden = !mensaje;
        formulario.querySelector(`[name="${campo}"]`)?.classList.toggle('campo-web__control--error', Boolean(mensaje));
    };

    const limpiarErrores = () => {
        formulario.querySelectorAll('[data-error]').forEach((hueco) => {
            hueco.hidden = true;
            hueco.textContent = '';
        });

        avisoGeneral.hidden = true;
        avisoGeneral.textContent = '';
    };

    const pedir = async (url) => {
        const respuesta = await fetch(url, { headers: { Accept: 'application/json' } });

        if (!respuesta.ok) {
            throw new Error(respuesta.status);
        }

        return respuesta.json();
    };

    /* --- Paso 2: calendario --------------------------------------------------- */

    const pintarMes = (datos) => {
        estado.mes = datos.mes;
        estado.limite = datos.maximo;
        mesActual.textContent = datos.etiqueta;
        anterior.disabled = datos.mes <= datos.minimo;
        siguiente.disabled = datos.mes >= datos.maximo;

        vaciar(dias);

        for (let hueco = 1; hueco < datos.primerDia; hueco++) {
            dias.appendChild(document.createElement('span'));
        }

        for (let dia = 1; dia <= datos.dias; dia++) {
            const fecha = `${datos.mes}-${String(dia).padStart(2, '0')}`;
            const motivo = datos.bloqueados[fecha];
            const pasado = fecha < datos.hoy;
            const boton = document.createElement('button');

            boton.type = 'button';
            boton.className = 'dia';
            boton.dataset.fecha = fecha;
            boton.textContent = String(dia);

            if (fecha === datos.hoy) {
                boton.classList.add('dia--hoy');
            }

            if (pasado || motivo) {
                boton.disabled = true;
                boton.classList.add('dia--bloqueado');
                boton.title = pasado ? 'Ya ha pasado' : (MOTIVOS[motivo] ?? 'No disponible');
            } else {
                boton.addEventListener('click', (evento) => {
                    evento.preventDefault();
                    elegirDia(fecha, boton);
                });
            }

            dias.appendChild(boton);
        }
    };

    const cargarMes = async (mes) => {
        dias.classList.add('calendario__dias--cargando');

        try {
            const datos = await pedir(`/api/disponibilidad/mes?modalidad=${estado.modalidad}&mes=${mes ?? ''}`);
            pintarMes(datos);
        } catch (error) {
            mesActual.textContent = 'No se ha podido cargar el calendario';
        } finally {
            dias.classList.remove('calendario__dias--cargando');
        }
    };

    const elegirDia = async (fecha, boton) => {
        dias.querySelectorAll('.dia--elegido').forEach((otro) => otro.classList.remove('dia--elegido'));
        boton.classList.add('dia--elegido');

        estado.fecha = fecha;
        estado.hora = null;
        campoFecha.value = fecha;
        campoHora.value = '';
        actualizarResumen();

        horas.hidden = false;
        horasTitulo.textContent = 'Buscando huecos…';
        vaciar(horasLista);

        try {
            const datos = await pedir(`/api/disponibilidad/dia?modalidad=${estado.modalidad}&fecha=${fecha}`);
            estado.duracion = datos.duracion;
            pintarHoras(datos);
        } catch (error) {
            horasTitulo.textContent = 'No se han podido cargar los huecos. Inténtalo otra vez.';
        }
    };

    const pintarHoras = (datos) => {
        vaciar(horasLista);

        const libres = datos.huecos.filter((hueco) => hueco.libre);

        if (datos.bloqueo || libres.length === 0) {
            horasTitulo.textContent = datos.bloqueo ?? `El ${datos.etiqueta.toLowerCase()} no queda ningún hueco libre. Prueba otro día.`;

            return;
        }

        horasTitulo.textContent = `${datos.etiqueta} · sesión de ${datos.duracion} minutos`;

        datos.huecos.forEach((hueco) => {
            const boton = document.createElement('button');

            boton.type = 'button';
            boton.className = 'hora';
            boton.textContent = hueco.hora;
            boton.disabled = !hueco.libre;

            if (!hueco.libre) {
                boton.classList.add('hora--ocupada');
                boton.title = MOTIVOS[hueco.motivo] ?? 'No disponible';
            } else {
                boton.addEventListener('click', (evento) => {
                    evento.preventDefault();
                    horasLista.querySelectorAll('.hora--elegida').forEach((otra) => otra.classList.remove('hora--elegida'));
                    boton.classList.add('hora--elegida');
                    estado.hora = hueco.hora;
                    campoHora.value = hueco.hora;
                    actualizarResumen();
                    abrirPaso(3);
                    formulario.querySelector('[data-paso="3"]')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                });
            }

            horasLista.appendChild(boton);
        });
    };

    const actualizarResumen = () => {
        if (!estado.fecha || !estado.hora) {
            resumen.hidden = true;

            return;
        }

        const dia = new Date(`${estado.fecha}T${estado.hora}`);
        const texto = dia.toLocaleDateString('es-ES', { weekday: 'long', day: 'numeric', month: 'long' });
        const modalidad = estado.modalidad === 'online' ? 'por videollamada' : 'en consulta';

        resumen.hidden = false;
        vaciar(resumen);

        const icono = document.createElement('i');
        icono.className = 'fa-regular fa-calendar-check';
        icono.setAttribute('aria-hidden', 'true');

        resumen.appendChild(icono);
        resumen.appendChild(document.createTextNode(` ${texto} a las ${estado.hora}, ${modalidad}.`));
    };

    /* --- Paso 1 --------------------------------------------------------------- */

    formulario.querySelectorAll('[data-modalidad]').forEach((opcion) => {
        opcion.addEventListener('change', () => {
            estado.modalidad = opcion.value;
            estado.fecha = null;
            estado.hora = null;
            campoFecha.value = '';
            campoHora.value = '';
            horas.hidden = true;
            actualizarResumen();
            abrirPaso(2);
            cargarMes(null);
            formulario.querySelector('[data-paso="2"]')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    });

    const moverMes = (pasos) => {
        const [anio, mes] = estado.mes.split('-').map(Number);
        const destino = new Date(anio, mes - 1 + pasos, 1);
        const texto = `${destino.getFullYear()}-${String(destino.getMonth() + 1).padStart(2, '0')}`;

        cargarMes(texto);
    };

    anterior.addEventListener('click', (evento) => {
        evento.preventDefault();
        moverMes(-1);
    });

    siguiente.addEventListener('click', (evento) => {
        evento.preventDefault();
        moverMes(1);
    });

    /* --- Paso 3: enviar ------------------------------------------------------- */

    formulario.addEventListener('submit', async (evento) => {
        evento.preventDefault();
        limpiarErrores();

        enviar.disabled = true;
        enviarTexto.textContent = 'Reservando…';

        try {
            const respuesta = await fetch(formulario.action, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': token, 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' },
                body: new FormData(formulario),
            });

            const datos = await respuesta.json().catch(() => ({}));

            if (respuesta.status === 422 && datos.errors) {
                Object.entries(datos.errors).forEach(([campo, mensajes]) => mostrarError(campo, mensajes[0]));
                avisoGeneral.textContent = 'Revisa los datos marcados.';
                avisoGeneral.hidden = false;

                return;
            }

            if (respuesta.status === 429) {
                avisoGeneral.textContent = 'Has hecho varios intentos seguidos. Espera un minuto y vuelve a probar.';
                avisoGeneral.hidden = false;

                return;
            }

            if (!respuesta.ok || !datos.ok) {
                avisoGeneral.textContent = datos.motivo ?? 'No hemos podido guardar la cita. Inténtalo otra vez.';
                avisoGeneral.hidden = false;

                if (datos.refrescar && estado.fecha) {
                    const boton = dias.querySelector(`[data-fecha="${estado.fecha}"]`);

                    if (boton) {
                        elegirDia(estado.fecha, boton);
                    }
                }

                return;
            }

            confirmar(datos.cita);
        } catch (error) {
            avisoGeneral.textContent = 'No hemos podido conectar. Comprueba tu conexión e inténtalo otra vez.';
            avisoGeneral.hidden = false;
        } finally {
            enviar.disabled = false;
            enviarTexto.textContent = 'Confirmar la cita';
        }
    });

    /* --- Ventanas ------------------------------------------------------------- */

    const abrirVentana = (id) => {
        const ventana = document.getElementById(id);

        if (!ventana) {
            return;
        }

        ventana.hidden = false;
        document.body.style.overflow = 'hidden';
        ventana.querySelector('[data-cerrar-ventana]')?.focus();
    };

    const cerrarVentanas = () => {
        document.querySelectorAll('[data-ventana]').forEach((ventana) => {
            ventana.hidden = true;
        });

        document.body.style.removeProperty('overflow');
    };

    document.querySelectorAll('[data-ventana]').forEach((ventana) => {
        ventana.addEventListener('click', (evento) => {
            if (evento.target.closest('[data-cerrar-ventana]')) {
                evento.preventDefault();
                cerrarVentanas();
            }
        });
    });

    document.addEventListener('keydown', (evento) => {
        if (evento.key === 'Escape') {
            cerrarVentanas();
        }
    });

    formulario.querySelector('[data-abrir-privacidad]')?.addEventListener('click', (evento) => {
        evento.preventDefault();
        abrirVentana('ventana-privacidad');
    });

    const confirmar = (cita) => {
        const lista = document.querySelector('[data-cita-resumen]');

        vaciar(lista);

        [
            ['fa-regular fa-calendar', cita.fecha],
            ['fa-regular fa-clock', cita.hora],
            ['fa-solid fa-location-dot', `${cita.modalidad} · ${cita.lugar}`],
        ].forEach(([icono, texto]) => {
            const fila = document.createElement('li');
            const marca = document.createElement('i');

            marca.className = icono;
            marca.setAttribute('aria-hidden', 'true');
            fila.appendChild(marca);
            fila.appendChild(document.createTextNode(` ${texto}`));
            lista.appendChild(fila);
        });

        document.querySelector('[data-cita-google]').href = cita.google;
        document.querySelector('[data-cita-ics]').href = cita.ics;

        abrirVentana('ventana-cita');

        formulario.reset();
        estado.fecha = null;
        estado.hora = null;
        resumen.hidden = true;
        horas.hidden = true;
        abrirPaso(1);
    };
});
