{{-- La eleccion real de modo claro/oscuro y color principal llega en la FASE 14. --}}
<x-panel.modal id="modal-apariencia" titulo="Apariencia del panel" icono="fa-solid fa-circle-half-stroke">
    <p>
        Muy pronto podrás elegir aquí entre el <strong>modo claro</strong> y el <strong>modo oscuro</strong>,
        y el color principal de tu panel entre ocho tonos suaves. Tu elección se guardará aunque cierres sesión.
    </p>

    <x-slot:pie>
        <x-panel.boton data-cerrar-modal>Entendido</x-panel.boton>
    </x-slot:pie>
</x-panel.modal>
