/*
 * Formulario de cita: al elegir modalidad y dia, pide los huecos a panel.api.disponibilidad
 * (que usa DisponibilidadService) y los pinta como botones. Los ocupados salen desactivados.
 * El servidor vuelve a comprobar el hueco al guardar: esto solo ayuda a elegir.
 */
document.addEventListener('DOMContentLoaded', () => {
    const formulario = document.querySelector('[data-formulario-cita]');

    if (!formulario) {
        return;
    }

    const duraciones = JSON.parse(formulario.dataset.duraciones);
    const diasConHorario = JSON.parse(formulario.dataset.diasConHorario);
    const campoFecha = formulario.querySelector('[data-campo-fecha]');
    const modalidades = [...formulario.querySelectorAll('[data-campo-modalidad]')];
    const contenedor = formulario.querySelector('[data-huecos]');
    const textoFecha = formulario.querySelector('[data-fecha-texto]');
    const textoDias = formulario.querySelector('[data-dias-horario]');
    const telefono = formulario.querySelector('input[name="telefono"]');

    const DIAS_PLURAL = ['', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábados', 'domingos'];

    let seleccionada = contenedor.dataset.horaSeleccionada || '';
    let numeroPeticion = 0;

    const modalidadActual = () => (modalidades.find((opcion) => opcion.checked) || {}).value || 'online';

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

    const crearAviso = (tipo, texto) => {
        const aviso = crear('div', `aviso aviso--${tipo}`);
        const icono = crear('i', `aviso__icono ${tipo === 'error' ? 'fa-solid fa-circle-exclamation' : 'fa-solid fa-triangle-exclamation'}`);
        icono.setAttribute('aria-hidden', 'true');
        aviso.append(icono, crear('div', 'aviso__contenido', texto));
        return aviso;
    };

    // El servidor calcula el primer dia con horas libres (mismas reglas que al guardar).
    const crearBotonProximoDia = (datos) => {
        if (!datos.proximo_dia) {
            return null;
        }

        const boton = crear('button', 'boton boton--secundario boton--pequeno', `Ir al próximo día con horas libres (${datos.proximo_dia_texto})`);
        boton.type = 'button';
        boton.addEventListener('click', (evento) => {
            evento.preventDefault();
            campoFecha.value = datos.proximo_dia;
            seleccionada = '';
            cargarHuecos();
        });

        return boton;
    };

    const crearAvisoBloqueo = (datos, modalidad) => {
        const aviso = crearAviso('atencion', datos.bloqueo);
        const contenido = aviso.querySelector('.aviso__contenido');
        const acciones = crear('div', 'huecos__acciones');
        const boton = crearBotonProximoDia(datos);

        if (boton) {
            acciones.appendChild(boton);
        }

        if (['sin_disponibilidad', 'modo_vacaciones', 'periodo_vacaciones'].includes(datos.bloqueo_tipo)) {
            const enlace = crear('a', 'boton boton--texto boton--pequeno', 'Ir a Disponibilidad');
            enlace.href = `${formulario.dataset.urlDisponibilidad}?modalidad=${modalidad}`;
            acciones.appendChild(enlace);
        }

        if (acciones.children.length) {
            contenido.appendChild(acciones);
        }

        return aviso;
    };

    const unirLista = (elementos) => (elementos.length > 1
        ? `${elementos.slice(0, -1).join(', ')} y ${elementos[elementos.length - 1]}`
        : elementos.join(''));

    const pintarDiasConHorario = () => {
        const modalidad = modalidadActual();
        const dias = diasConHorario[modalidad] || [];

        if (!dias.length) {
            const enlace = crear('a', null, 'Configúralo en Disponibilidad');
            enlace.href = `${formulario.dataset.urlDisponibilidad}?modalidad=${modalidad}`;
            textoDias.replaceChildren(document.createTextNode(`Todavía no tienes horario ${modalidad}. `), enlace);
            return;
        }

        textoDias.textContent = `Tienes horario ${modalidad} los ${unirLista(dias.map((dia) => DIAS_PLURAL[dia]))}.`;
    };

    const crearHueco = (hueco) => {
        const etiqueta = crear('label', hueco.libre ? 'hueco' : 'hueco hueco--ocupado');

        const entrada = crear('input', 'hueco__entrada');
        entrada.type = 'radio';
        entrada.name = 'hora_inicio';
        entrada.value = hueco.hora;
        entrada.disabled = !hueco.libre;
        entrada.checked = hueco.libre && hueco.hora === seleccionada;

        let detalle = 'libre';
        if (hueco.actual) {
            detalle = 'hora actual';
        } else if (hueco.motivo === 'pasado') {
            detalle = 'ya pasó';
        } else if (hueco.motivo === 'ocupado') {
            detalle = 'ocupado';
        }

        const caja = crear('span', 'hueco__caja');
        caja.append(crear('span', 'hueco__hora', `${hueco.hora} – ${hueco.fin}`), crear('span', 'hueco__detalle', detalle));

        etiqueta.append(entrada, caja);

        if (!hueco.libre) {
            etiqueta.title = hueco.motivo === 'pasado' ? 'Esa hora ya ha pasado' : 'Ya hay una cita a esa hora';
        }

        return etiqueta;
    };

    const cargarHuecos = async () => {
        pintarDiasConHorario();

        const fecha = campoFecha.value;
        const modalidad = modalidadActual();

        if (!fecha) {
            textoFecha.textContent = '';
            contenedor.replaceChildren(crear('p', 'huecos__vacio', 'Elige un día para ver los huecos libres.'));
            return;
        }

        const numero = ++numeroPeticion;
        const cargando = crear('p', 'huecos__cargando');
        const rueda = crear('i', 'fa-solid fa-circle-notch girando');
        rueda.setAttribute('aria-hidden', 'true');
        cargando.append(rueda, document.createTextNode(' Buscando huecos libres…'));
        contenedor.replaceChildren(cargando);

        const url = new URL(formulario.dataset.urlHuecos, window.location.origin);
        url.searchParams.set('fecha', fecha);
        url.searchParams.set('modalidad', modalidad);
        if (formulario.dataset.citaId) {
            url.searchParams.set('cita_id', formulario.dataset.citaId);
        }

        try {
            const respuesta = await fetch(url, {
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            });

            if (numero !== numeroPeticion) {
                return;
            }

            if (!respuesta.ok) {
                throw new Error(String(respuesta.status));
            }

            const datos = await respuesta.json();
            textoFecha.textContent = `· ${datos.fecha_texto} · sesiones de ${duraciones[modalidad]} min`;

            if (datos.bloqueo) {
                contenedor.replaceChildren(crearAvisoBloqueo(datos, modalidad));
                return;
            }

            if (!datos.huecos.length) {
                const vacio = crear('p', 'huecos__vacio', 'No hay huecos ese día. ');
                const boton = crearBotonProximoDia(datos);
                contenedor.replaceChildren(boton ? crear('div', 'huecos__acciones') : vacio);
                if (boton) {
                    contenedor.firstChild.append(vacio, boton);
                }
                return;
            }

            if (seleccionada && !datos.huecos.some((hueco) => hueco.hora === seleccionada && hueco.libre)) {
                seleccionada = '';
            }

            const nodos = datos.huecos.map(crearHueco);

            if (!datos.huecos.some((hueco) => hueco.libre)) {
                const aviso = crearAviso('atencion', 'Todos los huecos de ese día están ocupados o ya han pasado.');
                const boton = crearBotonProximoDia(datos);
                if (boton) {
                    const acciones = crear('div', 'huecos__acciones');
                    acciones.appendChild(boton);
                    aviso.querySelector('.aviso__contenido').appendChild(acciones);
                }
                nodos.unshift(aviso);
            }

            contenedor.replaceChildren(...nodos);
        } catch (error) {
            if (numero === numeroPeticion) {
                contenedor.replaceChildren(crearAviso('error', 'No se han podido cargar los huecos. Revisa tu conexión y vuelve a intentarlo.'));
            }
        }
    };

    contenedor.addEventListener('change', (evento) => {
        if (evento.target.name === 'hora_inicio') {
            seleccionada = evento.target.value;
        }
    });

    campoFecha.addEventListener('change', () => {
        seleccionada = '';
        cargarHuecos();
    });

    modalidades.forEach((opcion) => {
        opcion.addEventListener('change', () => {
            seleccionada = '';
            cargarHuecos();
        });
    });

    const avisoTelefono = formulario.querySelector('[data-aviso-telefono]');
    const campoNombre = formulario.querySelector('input[name="nombre"]');
    const campoApellidos = formulario.querySelector('input[name="apellidos"]');
    const campoEmail = formulario.querySelector('input[name="email"]');
    let esperaTelefono = null;
    let consultaTelefono = 0;

    const pintarAvisoTelefono = (texto) => {
        if (!texto) {
            avisoTelefono.hidden = true;
            avisoTelefono.replaceChildren();
            return;
        }

        const icono = crear('i', 'fa-solid fa-circle-info');
        icono.setAttribute('aria-hidden', 'true');
        avisoTelefono.replaceChildren(icono, crear('span', null, texto));
        avisoTelefono.hidden = false;
    };

    const comprobarTelefono = async () => {
        const digitos = telefono.value.replace(/\D/g, '');

        if (digitos.length < 9) {
            pintarAvisoTelefono('');
            return;
        }

        const numero = ++consultaTelefono;
        const url = new URL(formulario.dataset.urlPacienteTelefono, window.location.origin);
        url.searchParams.set('telefono', digitos);

        try {
            const respuesta = await fetch(url, { headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
            if (!respuesta.ok || numero !== consultaTelefono) {
                return;
            }

            const paciente = await respuesta.json();

            if (!paciente.existe) {
                pintarAvisoTelefono('');
                return;
            }

            if (!campoNombre.value.trim()) {
                campoNombre.value = paciente.nombre || '';
                campoApellidos.value = paciente.apellidos || '';
            }

            if (campoEmail && !campoEmail.value.trim() && paciente.email) {
                campoEmail.value = paciente.email;
            }

            pintarAvisoTelefono(`Este teléfono ya es de ${paciente.nombre_completo}: la cita se añadirá a su ficha. `
                + 'Si es otra persona, escribe su propio teléfono.');
        } catch (error) {
            pintarAvisoTelefono('');
        }
    };

    if (telefono) {
        telefono.addEventListener('input', () => {
            const limpio = telefono.value.replace(/[^\d+\s]/g, '');
            if (limpio !== telefono.value) {
                telefono.value = limpio;
            }

            clearTimeout(esperaTelefono);
            esperaTelefono = setTimeout(comprobarTelefono, 350);
        });

        if (!formulario.dataset.citaId && telefono.value) {
            comprobarTelefono();
        }
    }

    /* --- Buscador de pacientes (FASE 7) -------------------------------------------- */

    const campoPacienteId = formulario.querySelector('[data-campo-paciente-id]');
    const buscador = formulario.querySelector('[data-buscador-pacientes]');

    if (buscador && campoPacienteId) {
        const resultados = crear('ul', 'sugerencias');
        resultados.hidden = true;
        resultados.id = 'sugerencias-pacientes';
        resultados.setAttribute('role', 'listbox');
        buscador.setAttribute('role', 'combobox');
        buscador.setAttribute('aria-expanded', 'false');
        buscador.setAttribute('aria-controls', resultados.id);
        buscador.setAttribute('aria-autocomplete', 'list');
        buscador.parentElement.appendChild(resultados);

        let esperaBuscador = null;
        let consultaBuscador = 0;
        let marcado = -1;

        const cerrarSugerencias = () => {
            resultados.hidden = true;
            resultados.replaceChildren();
            buscador.setAttribute('aria-expanded', 'false');
            marcado = -1;
        };

        const marcar = (indice) => {
            const opciones = [...resultados.children];
            opciones.forEach((opcion, posicion) => {
                const activa = posicion === indice;
                opcion.classList.toggle('sugerencia--activa', activa);
                opcion.setAttribute('aria-selected', activa ? 'true' : 'false');
            });
            marcado = indice;
        };

        const elegir = (paciente) => {
            campoNombre.value = paciente.nombre || '';
            campoApellidos.value = paciente.apellidos || '';
            telefono.value = paciente.telefono || '';
            if (campoEmail) {
                campoEmail.value = paciente.email || '';
            }
            campoPacienteId.value = paciente.id;
            cerrarSugerencias();
            pintarAvisoTelefono('');
            campoNombre.focus();
        };

        const pintarSugerencias = (pacientes) => {
            if (!pacientes.length) {
                cerrarSugerencias();
                return;
            }

            resultados.replaceChildren(...pacientes.map((paciente) => {
                const opcion = crear('li', 'sugerencia');
                opcion.setAttribute('role', 'option');
                opcion.setAttribute('aria-selected', 'false');
                opcion.tabIndex = -1;

                const textos = crear('span', 'sugerencia__textos');
                textos.append(
                    crear('span', 'sugerencia__nombre', paciente.nombre_completo),
                    crear('span', 'sugerencia__detalle', paciente.telefono_texto),
                );
                opcion.append(crear('span', 'avatar avatar--mini', paciente.iniciales), textos);

                opcion.addEventListener('mousedown', (evento) => {
                    evento.preventDefault();
                    elegir(paciente);
                });

                return opcion;
            }));

            resultados.hidden = false;
            buscador.setAttribute('aria-expanded', 'true');
            marcar(-1);
        };

        const buscarPacientes = async () => {
            const texto = buscador.value.trim();

            if (texto.length < 2) {
                cerrarSugerencias();
                return;
            }

            const numero = ++consultaBuscador;
            const url = new URL(formulario.dataset.urlBuscarPacientes, window.location.origin);
            url.searchParams.set('q', texto);

            try {
                const respuesta = await fetch(url, { headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
                if (!respuesta.ok || numero !== consultaBuscador) {
                    return;
                }
                const datos = await respuesta.json();
                pintarSugerencias(datos.pacientes || []);
            } catch (error) {
                cerrarSugerencias();
            }
        };

        buscador.addEventListener('input', () => {
            campoPacienteId.value = '';
            clearTimeout(esperaBuscador);
            esperaBuscador = setTimeout(buscarPacientes, 300);
        });

        buscador.addEventListener('keydown', (evento) => {
            if (resultados.hidden) {
                return;
            }

            const total = resultados.children.length;

            if (evento.key === 'ArrowDown') {
                evento.preventDefault();
                marcar((marcado + 1) % total);
            } else if (evento.key === 'ArrowUp') {
                evento.preventDefault();
                marcar(marcado <= 0 ? total - 1 : marcado - 1);
            } else if (evento.key === 'Enter' && marcado >= 0) {
                evento.preventDefault();
                resultados.children[marcado].dispatchEvent(new MouseEvent('mousedown'));
            } else if (evento.key === 'Escape') {
                cerrarSugerencias();
            }
        });

        buscador.addEventListener('blur', () => setTimeout(cerrarSugerencias, 150));
        telefono.addEventListener('input', () => {
            campoPacienteId.value = '';
        });
    }

    // Calendario (FASE 5): reutiliza este formulario en un modal con dia, hora y modalidad precargados.
    formulario.addEventListener('cita:precargar', (evento) => {
        const { fecha, hora, modalidad } = evento.detail || {};

        formulario.querySelectorAll('.campo__error').forEach((error) => error.remove());
        formulario.querySelectorAll('.campo__control--error').forEach((control) => {
            control.classList.remove('campo__control--error');
            control.removeAttribute('aria-invalid');
        });
        formulario.querySelectorAll('input[type="text"], input[type="tel"], input[type="email"], textarea').forEach((campo) => {
            campo.value = '';
        });

        const estado = formulario.querySelector('select[name="estado"]');
        if (estado) {
            estado.value = 'confirmada';
        }

        pintarAvisoTelefono('');
        if (campoPacienteId) {
            campoPacienteId.value = '';
        }
        modalidades.forEach((opcion) => {
            opcion.checked = opcion.value === (modalidad || 'online');
        });
        campoFecha.value = fecha || '';
        seleccionada = hora || '';
        cargarHuecos();
    });

    cargarHuecos();
});
