{{--
    Modal de confirmacion unico para todo el panel (se incluye en el layout).
    Uso en cualquier formulario:
      <form method="POST" data-confirmar="¿Seguro que quieres borrar la cita de Ana?"
            data-confirmar-titulo="Borrar cita" data-confirmar-boton="Sí, borrar">
--}}
<x-panel.modal id="modal-confirmar" titulo="¿Estás segura?" icono="fa-solid fa-triangle-exclamation" variante="peligro">
    <p data-confirmar-mensaje>Esta acción no se puede deshacer.</p>

    <x-slot:pie>
        <x-panel.boton variante="fantasma" data-cerrar-modal>Cancelar</x-panel.boton>
        <x-panel.boton variante="peligro" icono="fa-solid fa-trash-can" data-confirmar-aceptar>Sí, borrar</x-panel.boton>
    </x-slot:pie>
</x-panel.modal>
