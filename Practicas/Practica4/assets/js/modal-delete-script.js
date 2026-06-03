document.addEventListener('DOMContentLoaded', () => {
    // 1. Seleccionamos todos los botones "Eliminar" (querySelectorAll porque son varios)
    const botonesEliminar = document.querySelectorAll('.btnEliminar');

    botonesEliminar.forEach(boton => {
        boton.addEventListener('click', function (e) {
            const codigo = e.currentTarget.getAttribute('data-codigo');

            // 2. Verificamos si el modal ya existe en el DOM (más seguro que una variable booleana)
            const modalExistente = document.getElementById('modalDelete');

            if (!modalExistente) {
                fetch('includes/modales/modalDelete.html')
                    .then(response => {
                        if (!response.ok) throw new Error('No se pudo encontrar modalDelete.html');
                        return response.text();
                    })
                    .then(data => {
                        document.getElementById('modalContainer').innerHTML = data;
                        
                        // Configurar el botón de confirmación SOLO UNA VEZ
                        document.getElementById('btnconfirmar').addEventListener('click', confirmarEliminacion);

                        // Mostrar el modal
                        mostrarModalDelete(codigo);
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error al cargar el modal de eliminación.');
                    });
            } else {
                // Si ya existe, solo actualizamos el código y lo mostramos
                mostrarModalDelete(codigo);
            }
        });
    });
});

function mostrarModalDelete(codigo) {
    document.getElementById('deleteCodigoProducto').value = codigo;
    const modal = new bootstrap.Modal(document.getElementById('modalDelete'));
    modal.show();
}

function confirmarEliminacion() {
    const codigo = document.getElementById('deleteCodigoProducto').value.trim();
    fetch('backend/productos/delete.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `codigo=${encodeURIComponent(codigo)}`
    })
    .then(response => response.text())
    .then(result => {
        alert(result);
        const modalInstance = bootstrap.Modal.getInstance(document.getElementById('modalDelete'));
        modalInstance.hide();
        location.reload();
    })
    .catch(error => console.error('Error:', error));
}