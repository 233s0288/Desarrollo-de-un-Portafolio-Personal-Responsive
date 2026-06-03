<?php
// Usar ruta absoluta basada en el directorio del archivo para evitar errores de include desde distintos puntos de entrada
require_once __DIR__ . '/../../includes/database/conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $codigo = trim($_POST['codigo'] ?? '');
    $nombre = trim($_POST['nombre'] ?? '');
    $costo = trim($_POST['costo'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');

    if ($codigo === '' || $nombre === '' || $costo === '' || $descripcion === '') {
        echo "Error: Todos los campos son obligatorios.";
        exit;
    }

    if (!is_numeric($costo)) {
        echo "Error: El costo debe ser un número válido.";
        exit;
    }

    // Convertir el costo a float para asegurar el tipo correcto en la consulta.
    $costo = floatval($costo);

    $resultado = agregarProducto($enlace, $codigo, $nombre, $costo, $descripcion);
    if ($resultado) {
        echo "Producto agregado exitosamente.";
    } else {
        echo "Error al agregar el producto: " . mysqli_error($enlace);
    }
}

function agregarProducto($enlace, $codigo, $nombre, $costo, $descripcion) {
    $stmt = mysqli_prepare($enlace, "INSERT INTO productos (codigoProducto, nombreProducto, costo, descripcion) VALUES (?, ?, ?, ?)");
    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "ssds", $codigo, $nombre, $costo, $descripcion);
    $resultado = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $resultado;
}
?>