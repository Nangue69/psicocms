/*
 * Componente <x-panel.editor>: convierte cada textarea [data-editor] en un editor Jodit en español,
 * con una barra de herramientas corta y subida de imagenes al servidor.
 * Si Jodit no carga, el textarea sigue funcionando como texto normal.
 */
document.addEventListener('DOMContentLoaded', () => {
    if (!window.Jodit) {
        return;
    }

    const token = document.querySelector('meta[name="csrf-token"]').content;
    const avisar = (texto, tipo) => {
        if (window.PsicoCMS && window.PsicoCMS.toast) {
            window.PsicoCMS.toast(texto, tipo);
        }
    };

    const BOTONES = [
        'paragraph', '|',
        'bold', 'italic', 'underline', '|',
        'ul', 'ol', '|',
        'align', '|',
        'link', 'image', 'hr', '|',
        'undo', 'redo', '|',
        'eraser', 'fullsize',
    ];

    const BOTONES_MOVIL = ['paragraph', 'bold', 'italic', 'ul', 'ol', 'link', 'image', 'undo', 'redo'];

    document.querySelectorAll('textarea[data-editor]').forEach((textarea) => {
        const editor = window.Jodit.make(textarea, {
            language: 'es',
            minHeight: Number(textarea.dataset.editorAlto) || 400,
            height: 'auto',
            placeholder: textarea.dataset.editorPlaceholder || '',
            toolbarAdaptive: true,
            toolbarSticky: false,
            buttons: BOTONES,
            buttonsMD: BOTONES,
            buttonsSM: BOTONES_MOVIL,
            buttonsXS: BOTONES_MOVIL,
            showCharsCounter: false,
            showWordsCounter: true,
            showXPathInStatusbar: false,
            askBeforePasteHTML: false,
            askBeforePasteFromWord: false,
            defaultActionOnPaste: 'insert_clear_html',
            disablePlugins: ['file', 'video', 'print', 'about', 'spellcheck', 'speech-recognize', 'ai-assistant'],
            controls: {
                paragraph: {
                    list: {
                        p: 'Normal',
                        h2: 'Título',
                        h3: 'Subtítulo',
                        h4: 'Apartado',
                        blockquote: 'Cita',
                    },
                },
            },
            uploader: {
                url: textarea.dataset.editorSubida,
                format: 'json',
                headers: { 'X-CSRF-TOKEN': token, Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                filesVariableName: (indice) => `imagenes[${indice}]`,
                insertImageAsBase64URI: false,
                imagesExtensions: ['jpg', 'jpeg', 'png', 'webp', 'gif'],
                isSuccess: (respuesta) => Boolean(respuesta && respuesta.success),
                getMessage: (respuesta) => (respuesta && respuesta.message) || '',
                process: (respuesta) => ({
                    files: (respuesta && respuesta.files) || [],
                    isImages: ((respuesta && respuesta.files) || []).map(() => true),
                    path: '',
                    baseurl: '',
                    error: respuesta && respuesta.success ? 0 : 1,
                    msg: (respuesta && respuesta.message) || '',
                }),
                defaultHandlerSuccess: (datos) => {
                    datos.files.forEach((url) => editor.s.insertImage(url, null, 600));
                    avisar(datos.msg || 'Imagen añadida.', 'exito');
                },
                defaultHandlerError: (error) => {
                    const mensaje = error && error.message && !/^\d+$/.test(error.message) ? error.message : '';
                    avisar(mensaje || 'No se ha podido subir la imagen. Usa JPG, PNG, WEBP o GIF de hasta 4 MB.', 'error');
                },
            },
        });

        // Registro por nombre de campo: otras pantallas (documentos legales) insertan texto en el editor.
        const PsicoCMS = (window.PsicoCMS = window.PsicoCMS || {});
        PsicoCMS.editores = PsicoCMS.editores || {};
        PsicoCMS.editores[textarea.name] = editor;

        // El formulario siempre envia el HTML actualizado, aunque se pulse Enter en otro campo.
        const formulario = textarea.closest('form');
        if (formulario) {
            formulario.addEventListener('submit', () => {
                textarea.value = editor.value;
            });
        }
    });
});
