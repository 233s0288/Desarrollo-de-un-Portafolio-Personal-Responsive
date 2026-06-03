
let modalLoaded = false;
document.getElementById('openModalBtn').addEventListener('click', function () {
    if (!modalLoaded) {
        // Cargar el modal solo la primera vez
        fetch('includes/modales/modalInsert.html')
            .then(response => {
                if (!response.ok) {
                    throw new Error('No se pudo encontrar modal.html');
                }
                return response.text();
            })
            .then(data => {
                document.getElementById('modalContainer').innerHTML = data;
                modalLoaded = true;

                // Agregar event listener al botón Agregar
                document.getElementById('btnAgregar').addEventListener('click', function () {
                    const codigo = document.getElementById('codigoProducto').value.trim();
                    const nombre = document.getElementById('nombreProducto').value.trim();
                    const costo = document.getElementById('costo').value.trim();
                    const descripcion = document.getElementById('descripcion').value.trim();

                    // Validaciones básicas del lado del cliente
                    if (!codigo || !nombre || !costo || !descripcion) {
                        alert('Todos los campos son obligatorios.');
                        return;
                    }

                    if (isNaN(costo)) {
                        alert('El costo debe ser un número válido.');
                        return;
                    }

                    // Enviar datos al servidor
                    fetch('backend/productos/insert.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: `codigo=${encodeURIComponent(codigo)}&nombre=${encodeURIComponent(nombre)}&costo=${encodeURIComponent(costo)}&descripcion=${encodeURIComponent(descripcion)}`
                    })
                        .then(response => response.text())
                        .then(result => {
                            alert(result); // Mostrar mensaje de éxito o error
                            // Cerrar el modal
                            const modal = bootstrap.Modal.getInstance(document.getElementById('staticBackdrop'));
                            modal.hide();
                            // Opcional: recargar la página o actualizar la tabla
                            location.reload();
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('Error al agregar el producto.');
                        });
                });  // Mostrar el modal
                    const modal = new bootstrap.Modal(document.getElementById('staticBackdrop'));
                    modal.show();
                })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error al cargar el modal. Asegúrate de que modal.html existe en la misma carpeta.');
                    });
            } else {
                // Si ya está cargado, solo mostrarlo
                const modal = new bootstrap.Modal(document.getElementById('staticBackdrop'));
                modal.show();
            }
});
