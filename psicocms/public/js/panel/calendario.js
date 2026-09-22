/*
 * Calendario de citas (FullCalendar 6). Las citas y las vacaciones las da el servidor. Al arrastrar una
 * cita, el servidor la revalida con DisponibilidadService: si el hueco no vale, se deshace y se explica.
 */
document.addEventListener('DOMContentLoaded', () => {
    const pagina = document.querySelector('[data-calendario-pagina]');

    if (!pagina || !window.FullCalendar) {
        return;
    }

    const PsicoCMS = window.PsicoCMS;
    const config = JSON.parse(pagina.dataset.configuracion);
    const token = document.querySelector('meta[name="csrf-token"]').content;
    const CLAVE_VISTA = 'psicocms.calendario.vista';
    const VISTAS = ['dayGridMonth', 'timeGridWeek', 'timeGridDay'];
    const MODALIDADES = ['online', 'presencial'];

    const titulo = pagina.querySelector('[data-calendario-titulo]');
    const cargando = pagina.querySelector('[data-calendario-cargando]');
    const botonesVista = [...pagina.querySelectorAll('[data-vista]')];

    const agenda = {
        fecha: pagina.querySelector('[data-agenda-fecha]'),
        lista: pagina.querySelector('[data-agenda-lista]'),
        vacia: pagina.querySelector('[data-agenda-vacia]'),
        vacaciones: pagina.querySelector('[data-agenda-vacaciones]'),
        vacacionesTexto: pagina.querySelector('[data-agenda-vacaciones-texto]'),
    };

    const modalNueva = document.getElementById('modal-nueva-cita');
    const formularioCita = modalNueva.querySelector('[data-formulario-cita]');
    const modalDetalle = document.getElementById('modal-detalle-cita');
    const selectorEstado = modalDetalle.querySelector('[data-detalle-estado]');
    const formularioEliminar = modalDetalle.querySelector('[data-detalle-eliminar]');

    let diaSeleccionado = config.fechaInicial;
    let citaAbierta = null;
    let calendario = null;

    /* --- Utilidades ------------------------------------------------------------------ */

    const crear = (etiqueta, clase, texto) => {
        const elemento = document.createElement(etiqueta);
        if (clase) {
            elemento.className = clase;
        }
        if (texto !== undefined && texto !== null) {
            elemento.textContent = texto;
        }
        return elemento;
    };

    const crearIcono = (clase) => {
        const icono = crear('i', clase);
        icono.setAttribute('aria-hidden', 'true');
        return icono;
    };

    const dosCifras = (numero) => String(numero).padStart(2, '0');
    const fechaISO = (fecha) => `${fecha.getFullYear()}-${dosCifras(fecha.getMonth() + 1)}-${dosCifras(fecha.getDate())}`;
    const horaDe = (fecha) => `${dosCifras(fecha.getHours())}:${dosCifras(fecha.getMinutes())}`;
    const aMinutos = (hora) => {
        const [horas, minutos] = hora.split(':').map(Number);
        return horas * 60 + minutos;
    };
    const mayuscula = (texto) => texto.charAt(0).toUpperCase() + texto.slice(1);
    const diaIso = (fecha) => fecha.getDay() || 7;
    const desdeISO = (texto) => {
        const [anio, mes, dia] = texto.split('-').map(Number);
        return new Date(anio, mes - 1, dia);
    };

    const formatoMes = new Intl.DateTimeFormat('es', { month: 'long' });
    const formatoDia = new Intl.DateTimeFormat('es', { weekday: 'long', day: 'numeric', month: 'long' });

    const duracionTexto = (minutos) => {
        const horas = Math.floor(minutos / 60);
        const resto = minutos % 60;
        if (!horas) {
            return `${resto} min`;
        }
        return resto ? `${horas} h ${resto} min` : `${horas} h`;
    };

    const leerVista = () => {
        try {
            const guardada = window.localStorage.getItem(CLAVE_VISTA);
            if (VISTAS.includes(guardada)) {
                return guardada;
            }
        } catch (error) {
            // Sin almacenamiento: se usa la vista por defecto.
        }
        return window.innerWidth < 768 ? 'timeGridDay' : 'dayGridMonth';
    };

    const guardarVista = (vista) => {
        try {
            window.localStorage.setItem(CLAVE_VISTA, vista);
        } catch (error) {
            // Sin almacenamiento: no se recuerda la vista.
        }
    };

    const mensajeDeError = (datos) => {
        if (datos && datos.errors) {
            const primero = Object.values(datos.errors)[0];
            if (primero && primero.length) {
                return primero[0];
            }
        }
        if (datos && datos.message) {
            return datos.message;
        }
        return 'Algo ha fallado. Revisa tu conexión y vuelve a intentarlo.';
    };

    const peticion = async (url, { metodo = 'GET', datos = null } = {}) => {
        const opciones = {
            method: metodo === 'GET' ? 'GET' : 'POST',
            headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': token },
        };

        if (metodo !== 'GET') {
            const cuerpo = new FormData();
            cuerpo.append('_method', metodo);
            Object.entries(datos || {}).forEach(([clave, valor]) => cuerpo.append(clave, valor));
            opciones.body = cuerpo;
        }

        const respuesta = await fetch(url, opciones);
        let resultado = null;

        try {
            resultado = await respuesta.json();
        } catch (error) {
            resultado = null;
        }

        if (!respuesta.ok) {
            throw new Error(mensajeDeError(resultado));
        }

        return resultado;
    };

    const fuenteRango = (url) => (info, exito, fallo) => {
        const direccion = new URL(url, window.location.origin);
        direccion.searchParams.set('desde', fechaISO(info.start));
        direccion.searchParams.set('hasta', fechaISO(info.end));
        peticion(direccion).then(exito).catch(fallo);
    };

    const esCita = (evento) => evento.extendedProps.tipo === 'cita';

    /* --- Nueva cita (reutiliza el formulario de citas dentro de un modal) ------------ */

    // Busca la modalidad cuyo hueco marcado contiene esa hora (online primero) y ajusta la hora a su inicio.
    const huecoQueContiene = (fecha, minutos) => {
        for (const modalidad of MODALIDADES) {
            const horas = (config.huecos[modalidad] || {})[diaIso(fecha)] || [];
            const hora = horas.find((inicio) => aMinutos(inicio) <= minutos && minutos < aMinutos(inicio) + config.duraciones[modalidad]);
            if (hora) {
                return { modalidad, hora };
            }
        }
        return { modalidad: 'online', hora: '' };
    };

    const abrirNuevaCita = ({ fecha, hora = '', modalidad = 'online' }) => {
        formularioCita.dispatchEvent(new CustomEvent('cita:precargar', { detail: { fecha, hora, modalidad } }));
        PsicoCMS.modales.abrir(modalNueva);
    };

    const nuevaCitaEnDiaSeleccionado = () => {
        abrirNuevaCita({ fecha: diaSeleccionado < config.hoy ? config.hoy : diaSeleccionado });
    };

    /* --- Agenda del dia ---------------------------------------------------------------- */

    const vacacionesDelDia = (fecha) => calendario.getEvents().find((evento) => !esCita(evento)
        && fechaISO(evento.start) <= fecha
        && (!evento.end || fecha < fechaISO(evento.end)));

    const crearElementoAgenda = (evento) => {
        const datos = evento.extendedProps;
        const boton = crear('button', `agenda__cita agenda__cita--${datos.modalidad} agenda__cita--${datos.estado}`);
        boton.type = 'button';

        const hora = crear('span', 'agenda__hora');
        hora.append(crear('strong', null, datos.inicio), crear('small', null, duracionTexto(datos.duracion)));

        const modalidad = crear('span', 'agenda__modalidad');
        modalidad.append(crearIcono(datos.modalidadIcono), document.createTextNode(` ${datos.modalidadTexto}`));

        const textos = crear('span', 'agenda__datos');
        textos.append(crear('strong', 'agenda__paciente', evento.title), modalidad);

        boton.append(hora, textos);

        if (datos.estado !== 'confirmada') {
            boton.appendChild(crear('span', `agenda__estado agenda__estado--${datos.estado}`, datos.estadoTexto));
        }

        boton.addEventListener('click', (clic) => {
            clic.preventDefault();
            abrirDetalle(evento);
        });

        const elemento = crear('li');
        elemento.appendChild(boton);
        return elemento;
    };

    const pintarAgenda = () => {
        if (!calendario) {
            return;
        }

        const fecha = desdeISO(diaSeleccionado);
        agenda.fecha.textContent = mayuscula(formatoDia.format(fecha));

        const vacaciones = vacacionesDelDia(diaSeleccionado);
        agenda.vacaciones.hidden = !vacaciones;
        if (vacaciones) {
            agenda.vacacionesTexto.textContent = `Este día estás de vacaciones (${vacaciones.title.toLowerCase()}).`;
        }

        const citas = calendario.getEvents()
            .filter((evento) => esCita(evento) && fechaISO(evento.start) === diaSeleccionado)
            .sort((a, b) => a.start - b.start);

        const elementos = [];
        let finAnterior = null;

        citas.forEach((evento) => {
            const inicio = aMinutos(evento.extendedProps.inicio);

            if (finAnterior !== null && inicio - finAnterior >= 60) {
                const separador = crear('li', 'agenda__separador');
                separador.appendChild(crear('span', null, `Libre · ${duracionTexto(inicio - finAnterior)}`));
                elementos.push(separador);
            }

            elementos.push(crearElementoAgenda(evento));

            if (evento.extendedProps.estado !== 'cancelada') {
                finAnterior = Math.max(finAnterior || 0, aMinutos(evento.extendedProps.fin));
            }
        });

        agenda.lista.replaceChildren(...elementos);
        agenda.vacia.hidden = citas.length > 0;
    };

    const marcarDiaSeleccionado = () => {
        pagina.querySelectorAll('.calendario__dia--seleccionado').forEach((celda) => {
            celda.classList.remove('calendario__dia--seleccionado');
        });
        pagina.querySelectorAll(`.fc-daygrid-day[data-date="${diaSeleccionado}"], .fc-col-header-cell[data-date="${diaSeleccionado}"]`)
            .forEach((celda) => celda.classList.add('calendario__dia--seleccionado'));
    };

    const seleccionarDia = (fecha) => {
        diaSeleccionado = fecha;
        marcarDiaSeleccionado();
        pintarAgenda();
    };

    /* --- Detalle de una cita ------------------------------------------------------------ */

    const rellenar = (clave, texto) => {
        modalDetalle.querySelector(`[data-detalle="${clave}"]`).textContent = texto || '';
    };

    const enlace = (clave, href) => {
        const elemento = modalDetalle.querySelector(`[data-detalle-enlace="${clave}"]`);
        elemento.hidden = !href;
        if (href) {
            elemento.href = href;
        }
    };

    const pintarEstado = (estado) => {
        selectorEstado.value = estado;
        selectorEstado.dataset.estadoActual = estado;
        selectorEstado.className = `selector-estado selector-estado--${estado}`;
    };

    const abrirDetalle = (evento) => {
        const datos = evento.extendedProps;
        const paciente = datos.paciente;
        citaAbierta = evento;

        modalDetalle.querySelector('[data-modal-titulo]').textContent = `Cita con ${evento.title}`;
        rellenar('iniciales', paciente ? paciente.iniciales : '?');
        rellenar('paciente', evento.title);
        rellenar('telefono', paciente ? paciente.telefono : '');
        rellenar('fecha', datos.fechaLarga);
        rellenar('hora', `${datos.inicio} – ${datos.fin} (${duracionTexto(datos.duracion)})`);
        rellenar('origen', datos.origen);
        rellenar('motivo', datos.motivo);
        rellenar('notas', datos.notas);
        modalDetalle.querySelector('[data-detalle-fila="motivo"]').hidden = !datos.motivo;
        modalDetalle.querySelector('[data-detalle-fila="notas"]').hidden = !datos.notas;

        const badge = modalDetalle.querySelector('[data-detalle-modalidad]');
        badge.className = `badge badge--${datos.modalidadBadge}`;
        badge.querySelector('i').className = datos.modalidadIcono;
        badge.querySelector('span').textContent = datos.modalidadTexto;

        modalDetalle.querySelector('[data-detalle-contacto]').hidden = !paciente;
        enlace('ficha', paciente && paciente.ficha);
        enlace('llamar', paciente && paciente.llamar);
        enlace('whatsapp', paciente && paciente.whatsapp);
        enlace('email', paciente && paciente.email ? `mailto:${paciente.email}` : null);
        enlace('ver', datos.urls.ver);
        enlace('editar', datos.urls.editar);

        pintarEstado(datos.estado);
        modalDetalle.querySelector('[data-detalle-no-movible]').hidden = datos.movible;

        formularioEliminar.action = datos.urls.eliminar;
        formularioEliminar.dataset.confirmar = `¿Seguro que quieres eliminar la cita de ${datos.descripcion}?`;

        PsicoCMS.modales.abrir(modalDetalle);
    };

    selectorEstado.addEventListener('change', async () => {
        if (!citaAbierta) {
            return;
        }

        const anterior = selectorEstado.dataset.estadoActual;
        selectorEstado.disabled = true;

        try {
            const resultado = await peticion(citaAbierta.extendedProps.urls.estado, {
                metodo: 'PATCH',
                datos: { estado: selectorEstado.value },
            });
            pintarEstado(resultado.estado);
            PsicoCMS.toast(resultado.mensaje, 'exito');
            calendario.refetchEvents();
        } catch (error) {
            pintarEstado(anterior);
            PsicoCMS.toast('No se ha podido cambiar el estado. Inténtalo de nuevo.', 'error');
        } finally {
            selectorEstado.disabled = false;
        }
    });

    /* --- Mover una cita arrastrandola ------------------------------------------------- */

    const moverCita = async (info) => {
        const evento = info.event;

        try {
            const resultado = await peticion(evento.extendedProps.urls.mover, {
                metodo: 'PATCH',
                datos: { fecha: fechaISO(evento.start), hora_inicio: horaDe(evento.start) },
            });
            PsicoCMS.toast(resultado.mensaje, 'exito');
            seleccionarDia(fechaISO(evento.start));
        } catch (error) {
            info.revert();
            PsicoCMS.toast(`No se ha movido la cita. ${error.message}`, 'error');
        } finally {
            calendario.refetchEvents();
        }
    };

    /* --- Calendario ----------------------------------------------------------------------- */

    const contenidoEvento = (argumento) => {
        const evento = argumento.event;

        if (!esCita(evento)) {
            return true;
        }

        const datos = evento.extendedProps;
        const contenido = crear('span', 'evento__contenido');
        const esMes = argumento.view.type === 'dayGridMonth';

        contenido.append(
            crearIcono(`evento__icono ${datos.modalidadIcono}`),
            crear('span', 'evento__hora', esMes ? datos.inicio : `${datos.inicio} – ${datos.fin}`),
            crear('span', 'evento__nombre', evento.title),
        );

        return { domNodes: [contenido] };
    };

    const tituloDe = (vista) => {
        if (vista.type === 'dayGridMonth') {
            const referencia = vista.currentStart;
            return `${mayuscula(formatoMes.format(referencia))} ${referencia.getFullYear()}`;
        }
        return mayuscula(vista.title);
    };

    const marcarVista = (tipo) => {
        botonesVista.forEach((boton) => {
            const activa = boton.dataset.vista === tipo;
            boton.classList.toggle('segmentos__opcion--activa', activa);
            boton.setAttribute('aria-pressed', activa ? 'true' : 'false');
        });
    };

    const alPulsarFecha = (info) => {
        const fecha = fechaISO(info.date);
        seleccionarDia(fecha);

        if (info.view.type === 'dayGridMonth') {
            return;
        }

        if (info.date < new Date()) {
            PsicoCMS.toast('Esa hora ya ha pasado: elige una hora a partir de ahora para apuntar una cita.', 'info');
            return;
        }

        abrirNuevaCita({ fecha, ...huecoQueContiene(info.date, aMinutos(horaDe(info.date))) });
    };

    const formatoHora = { hour: '2-digit', minute: '2-digit', hour12: false };

    calendario = new window.FullCalendar.Calendar(pagina.querySelector('[data-calendario]'), {
        locale: 'es',
        firstDay: 1,
        initialView: leerVista(),
        initialDate: config.fechaInicial,
        headerToolbar: false,
        height: 'auto',
        allDaySlot: false,
        nowIndicator: true,
        slotMinTime: config.limites.inicio,
        slotMaxTime: config.limites.fin,
        slotDuration: '00:30:00',
        snapDuration: '00:05:00',
        slotLabelFormat: formatoHora,
        eventTimeFormat: formatoHora,
        dayMaxEvents: 3,
        eventDisplay: 'block',
        eventInteractive: true,
        editable: true,
        eventDurationEditable: false,
        businessHours: config.franjas.map((franja) => ({
            daysOfWeek: [franja.dia % 7],
            startTime: franja.inicio,
            endTime: franja.fin,
        })),
        eventSources: [
            { id: 'citas', events: fuenteRango(config.urls.citas) },
            { id: 'bloqueos', events: fuenteRango(config.urls.bloqueos) },
        ],
        loading: (activo) => {
            cargando.hidden = !activo;
        },
        eventSourceFailure: () => {
            PsicoCMS.toast('No se han podido cargar las citas. Revisa tu conexión y recarga la página.', 'error');
        },
        datesSet: (info) => {
            titulo.textContent = tituloDe(info.view);
            marcarVista(info.view.type);
            guardarVista(info.view.type);

            const inicio = fechaISO(info.view.activeStart);
            const fin = fechaISO(info.view.activeEnd);

            if (diaSeleccionado < inicio || diaSeleccionado >= fin) {
                const hoy = config.hoy;
                diaSeleccionado = hoy >= inicio && hoy < fin ? hoy : fechaISO(info.view.currentStart);
            }

            marcarDiaSeleccionado();
            pintarAgenda();
        },
        eventsSet: pintarAgenda,
        dayCellDidMount: (info) => {
            if (fechaISO(info.date) === diaSeleccionado) {
                info.el.classList.add('calendario__dia--seleccionado');
            }
        },
        eventContent: contenidoEvento,
        eventDidMount: (info) => {
            if (esCita(info.event)) {
                const datos = info.event.extendedProps;
                info.el.title = `${datos.inicio}–${datos.fin} · ${info.event.title} · ${datos.modalidadTexto} · ${datos.estadoTexto}`;
            }
        },
        eventClick: (info) => {
            info.jsEvent.preventDefault();
            if (esCita(info.event)) {
                abrirDetalle(info.event);
            }
        },
        dateClick: alPulsarFecha,
        eventDrop: moverCita,
    });

    calendario.render();

    /* --- Controles ------------------------------------------------------------------------ */

    pagina.querySelectorAll('[data-calendario-accion]').forEach((boton) => {
        boton.addEventListener('click', (evento) => {
            evento.preventDefault();
            const accion = boton.dataset.calendarioAccion;

            if (accion === 'anterior') {
                calendario.prev();
            } else if (accion === 'siguiente') {
                calendario.next();
            } else {
                calendario.today();
                seleccionarDia(config.hoy);
            }
        });
    });

    botonesVista.forEach((boton) => {
        boton.addEventListener('click', (evento) => {
            evento.preventDefault();
            calendario.changeView(boton.dataset.vista, diaSeleccionado);
        });
    });

    pagina.querySelectorAll('[data-nueva-cita]').forEach((boton) => {
        boton.addEventListener('click', (evento) => {
            evento.preventDefault();
            nuevaCitaEnDiaSeleccionado();
        });
    });

    pagina.querySelectorAll('[data-agenda-nueva]').forEach((boton) => {
        boton.addEventListener('click', (evento) => {
            evento.preventDefault();
            nuevaCitaEnDiaSeleccionado();
        });
    });

    modalDetalle.addEventListener('modal:cerrado', () => {
        citaAbierta = null;
    });

    // Si el alta desde el calendario volvio con errores, se reabre el modal con lo escrito.
    if (modalNueva.dataset.abrirAlCargar === '1') {
        PsicoCMS.modales.abrir(modalNueva);
    }
});
