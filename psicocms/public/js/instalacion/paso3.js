document.addEventListener('DOMContentLoaded', () => {
    /* --- Repetidor de servicios --------------------------------------- */

    const lista = document.getElementById('lista-servicios');
    const botonAnadirServicio = document.getElementById('anadir-servicio');

    const crearCampo = (etiqueta, atributos) => {
        const contenedor = document.createElement('div');
        contenedor.className = 'campo';

        const rotulo = document.createElement('label');
        rotulo.className = 'campo__etiqueta';
        rotulo.setAttribute('for', atributos.id);
        rotulo.textContent = etiqueta;

        const entrada = document.createElement('input');
        entrada.className = 'campo__control';
        entrada.type = 'text';
        Object.entries(atributos).forEach(([clave, valor]) => {
            entrada.setAttribute(clave === 'maxlength' ? 'maxlength' : clave, valor);
        });

        contenedor.append(rotulo, entrada);

        return contenedor;
    };

    const crearFilaServicio = (indice) => {
        const fila = document.createElement('div');
        fila.className = 'repetidor__fila';
        fila.dataset.filaServicio = '';

        const titulo = crearCampo('Nombre', {
            id: `servicio-titulo-${indice}`,
            name: `servicios[${indice}][titulo]`,
            maxlength: '120',
            placeholder: 'Terapia de pareja',
        });

        const descripcion = crearCampo('Breve descripción', {
            id: `servicio-desc-${indice}`,
            name: `servicios[${indice}][descripcion]`,
            maxlength: '500',
            placeholder: 'Para recuperar la comunicación.',
        });

        const icono = document.createElement('input');
        icono.type = 'hidden';
        icono.name = `servicios[${indice}][icono]`;
        icono.value = 'fa-solid fa-heart';
        descripcion.appendChild(icono);

        const quitar = document.createElement('button');
        quitar.type = 'button';
        quitar.className = 'repetidor__quitar';
        quitar.dataset.quitarServicio = '';
        quitar.setAttribute('aria-label', 'Quitar este servicio');

        const papelera = document.createElement('i');
        papelera.className = 'fa-solid fa-trash-can';
        quitar.appendChild(papelera);

        fila.append(titulo, descripcion, quitar);

        return fila;
    };

    if (lista && botonAnadirServicio) {
        botonAnadirServicio.addEventListener('click', (evento) => {
            evento.preventDefault();

            if (lista.children.length >= 12) {
                return;
            }

            const fila = crearFilaServicio(lista.children.length);
            lista.appendChild(fila);
            fila.querySelector('input')?.focus();
        });

        lista.addEventListener('click', (evento) => {
            const boton = evento.target.closest('[data-quitar-servicio]');

            if (!boton) {
                return;
            }

            evento.preventDefault();

            if (lista.children.length > 1) {
                boton.closest('[data-fila-servicio]').remove();
            } else {
                lista.querySelectorAll('input[type="text"]').forEach((campo) => {
                    campo.value = '';
                });
            }
        });
    }

    /* --- Chips de especialidades --------------------------------------- */

    const chips = document.getElementById('chips-especialidades');
    const entrada = document.getElementById('entrada-especialidad');
    const botonAnadirEspecialidad = document.getElementById('anadir-especialidad');

    const yaExiste = (valor) => [...chips.querySelectorAll('input[name="especialidades[]"]')]
        .some((campo) => campo.value.toLowerCase() === valor.toLowerCase());

    const anadirChip = () => {
        const valor = entrada.value.trim();

        if (!valor || yaExiste(valor)) {
            entrada.value = '';
            return;
        }

        const chip = document.createElement('span');
        chip.className = 'chip';
        chip.appendChild(document.createTextNode(valor));

        const oculto = document.createElement('input');
        oculto.type = 'hidden';
        oculto.name = 'especialidades[]';
        oculto.value = valor;

        const quitar = document.createElement('button');
        quitar.type = 'button';
        quitar.className = 'chip__quitar';
        quitar.dataset.quitarChip = '';
        quitar.setAttribute('aria-label', `Quitar ${valor}`);

        const equis = document.createElement('i');
        equis.className = 'fa-solid fa-xmark';
        quitar.appendChild(equis);

        chip.append(oculto, quitar);
        chips.appendChild(chip);

        entrada.value = '';
        entrada.focus();
    };

    if (chips && entrada && botonAnadirEspecialidad) {
        botonAnadirEspecialidad.addEventListener('click', (evento) => {
            evento.preventDefault();
            anadirChip();
        });

        entrada.addEventListener('keydown', (evento) => {
            if (evento.key === 'Enter' || evento.key === ',') {
                evento.preventDefault();
                anadirChip();
            }
        });

        chips.addEventListener('click', (evento) => {
            const boton = evento.target.closest('[data-quitar-chip]');

            if (!boton) {
                return;
            }

            evento.preventDefault();
            boton.closest('.chip').remove();
        });
    }

    /* --- Telefonos: solo digitos ---------------------------------------- */

    ['telefono_citas', 'whatsapp'].forEach((id) => {
        const campo = document.getElementById(id);

        if (!campo) {
            return;
        }

        campo.addEventListener('input', () => {
            const limpio = campo.value.replace(/[^\d+\s]/g, '');

            if (limpio !== campo.value) {
                campo.value = limpio;
            }
        });
    });
});
