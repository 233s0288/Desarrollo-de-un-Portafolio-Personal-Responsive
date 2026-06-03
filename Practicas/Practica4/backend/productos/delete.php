<?php
require_once __DIR__ . '/../../includes/database/conexion.php';

function eliminarProducto($enlace, $codigo) {
    $stmt = mysqli_prepare($enlace, "DELETE FROM productos WHERE codigoProducto = ?");
    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "s", $codigo);
    $resultado = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $resultado;
}



if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $codigo = isset($_POST['codigo']) ? trim($_POST['codigo']) : '';

    if (empty($codigo)) {
        echo "Error: El código del producto es obligatorio.";
        exit;
    }

    if (eliminarProducto($enlace, $codigo)) {
        echo "Producto eliminado correctamente.";
    } else {
        echo "Error al eliminar el producto.";
    }
}
?>
