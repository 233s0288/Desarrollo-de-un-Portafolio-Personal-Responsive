<?php
require_once __DIR__ . '/../../includes/database/conexion.php';

function actualizarProducto($enlace, $codigo, $nombre, $costo, $descripcion)
{
    $stmt = mysqli_prepare($enlace, "UPDATE productos SET nombreProducto = ?, costo = ?, descripcion = ? WHERE codigoProducto = ?");
    if (!$stmt) {
        return false;
    }

    // Corregido: "sdss" -> string(nombre), double(costo), string(descripcion), string(codigo)
    mysqli_stmt_bind_param($stmt, "sdss", $nombre, $costo, $descripcion, $codigo);
    $resultado = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $resultado;
}

// Procesar la solicitud POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $codigo = isset($_POST['codigo']) ? trim($_POST['codigo']) : '';
    $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
    $costo = isset($_POST['costo']) ? trim($_POST['costo']) : '';
    $descripcion = isset($_POST['descripcion']) ? trim($_POST['descripcion']) : '';

    // Validaciones
    if (empty($codigo) || empty($nombre) || empty($costo) || empty($descripcion)) {
        echo "Error: Todos los campos son obligatorios.";
        exit;
    }

    if (!is_numeric($costo)) {
        echo "Error: El costo debe ser un número válido.";
        exit;
    }

    // Actualizar el producto
    if (actualizarProducto($enlace, $codigo, $nombre, $costo, $descripcion)) {
        echo "Producto actualizado correctamente.";
    } else {
        echo "Error al actualizar el producto.";
    }
}
?>