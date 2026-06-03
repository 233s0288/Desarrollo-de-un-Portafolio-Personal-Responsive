<?php
// 1. Configuración de la conexión
$servidor = "localhost";
$usuario  = "root";
$password = "cementera";
$base_datos = "Tienda";

// 2. Intentar conectar (Usando mysqli)
$enlace = mysqli_connect($servidor, $usuario, $password, $base_datos);

if (!$enlace) {
    echo "Error: No se pudo conectar a MySQL." . PHP_EOL;
    echo "Error de depuración: " . mysqli_connect_errno() . PHP_EOL;
    echo "Error de depuración: " . mysqli_connect_error() . PHP_EOL;
    exit;
} else {

}
?>