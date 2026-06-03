document.addEventListener('DOMContentLoaded', () => {
    // 1. Seleccionar todos los botones de actualizar
    const botones = document.querySelectorAll('.btnActualizar');

    botones.forEach(boton => {
        boton.addEventListener('click', function (e) {
            const target = e.currentTarget;

            // Datos del producto seleccionado
            const datosProducto = {
                codigo: target.getAttribute('data-codigo'),
                nombre: target.getAttribute('data-nombre'),
                costo: target.getAttribute('data-costo'),
                desc: target.getAttribute('data-descripcion')
            };

            // Verificar si el modal ya existe en el DOM (por si fue sobrescrito por otro modal)
            const modalExistente = document.getElementById('modalUpdate');

            if (!modalExistente) {
                fetch('includes/modales/modalUpdate.html')
                    .then(response => {
                        if (!response.ok) throw new Error('No se pudo cargar el modal');
                        return response.text();
                    })
                    .then(html => {
                        document.getElementById('modalContainer').innerHTML = html;
                        mostrarModal(datosProducto);
                        // Asignamos el evento guardar SOLO la primera vez que se carga el HTML
                        asignarEventoGuardar();
                    })
                    .catch(error => console.error('Error:', error));
            } else {
                mostrarModal(datosProducto);
            }
        });
    });
});

function mostrarModal(datos) {
    // Llenar los campos
    document.getElementById('updateCodigoProducto').value = datos.codigo;
    document.getElementById('updateNombreProducto').value = datos.nombre;
    document.getElementById('updateCosto').value = datos.costo;
    document.getElementById('updateDescripcion').value = datos.desc;
    document.getElementById('originalCodigo').value = datos.codigo;

    // Inicializar y mostrar
    const modalEl = document.getElementById('modalUpdate');
    const myModal = new bootstrap.Modal(modalEl);
    myModal.show();
}

function asignarEventoGuardar() {
    const btnEditar = document.getElementById('btnEditar');
    if (btnEditar) {
        btnEditar.addEventListener('click', function (e) {
            e.preventDefault();
            
            const codigo = document.getElementById('updateCodigoProducto').value.trim();
            const nombre = document.getElementById('updateNombreProducto').value.trim();
            const costo = document.getElementById('updateCosto').value.trim();
            const descripcion = document.getElementById('updateDescripcion').value.trim();
            const originalCodigo = document.getElementById('originalCodigo').value;

            // Validaciones básicas
            if (!codigo || !nombre || !costo || !descripcion) {
                alert('Por favor, complete todos los campos.');
                return;
            }

            // Enviar datos
            fetch('backend/productos/update.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `originalCodigo=${encodeURIComponent(originalCodigo)}&codigo=${encodeURIComponent(codigo)}&nombre=${encodeURIComponent(nombre)}&costo=${encodeURIComponent(costo)}&descripcion=${encodeURIComponent(descripcion)}`
            })
            .then(response => response.text())
            .then(result => {
                alert(result);
                const modalElement = document.getElementById('modalUpdate');
                const modal = bootstrap.Modal.getInstance(modalElement);
                modal.hide();
                location.reload();
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al actualizar el producto.');
            });
        });
    }
}