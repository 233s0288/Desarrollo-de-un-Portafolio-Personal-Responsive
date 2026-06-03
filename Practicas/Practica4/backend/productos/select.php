<?php
// Usar ruta absoluta basada en el directorio del archivo para evitar errores de include desde distintos puntos de entrada
require_once __DIR__ . '/../../includes/database/conexion.php';
function obtenerProductos($conexion) {
    $query = "SELECT codigoProducto,nombreProducto,costo,descripcion
              FROM productos
              ORDER BY nombreProducto ASC";
   
    $resultado = mysqli_query($conexion, $query);
    $productos = [];
   
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $productos[] = $fila;
    }
   
    return $productos;
}