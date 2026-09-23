/*
 * Documentos legales: los botones de datos insertan su hueco ({{nombre}}, {{dni}}...) en el editor,
 * justo donde esté el cursor.
 */
document.addEventListener('DOMContentLoaded', () => {
    const botones = [...document.querySelectorAll('[data-insertar]')];

    if (!botones.length) {
        return;
    }

    const editor = () => (window.PsicoCMS && window.PsicoCMS.editores ? window.PsicoCMS.editores.contenido : null);

    botones.forEach((boton) => {
        boton.addEventListener('click', (evento) => {
            evento.preventDefault();

            const texto = boton.dataset.insertar;
            const instancia = editor();

            if (instancia) {
                instancia.s.focus();
                instancia.s.insertHTML(texto);
            } else {
                const campo = document.querySelector('textarea[name="contenido"]');
                if (!campo) {
                    return;
                }
                const inicio = campo.selectionStart ?? campo.value.length;
                campo.value = campo.value.slice(0, inicio) + texto + campo.value.slice(campo.selectionEnd ?? inicio);
                campo.focus();
            }

            window.PsicoCMS.toast(`Añadido ${texto} al texto.`, 'exito');
        });
    });
});
