<?php
// 1. Configuración de la conexión
$servidor = "localhost";
$usuario  = "root";
$password = "cementera";
$base_datos = "Practica01_PaginasWeb";


// 2. Intentar conectar (Usando mysqli)s
$enlace = mysqli_connect($servidor, $usuario, $password, $base_datos);

if (!$enlace) {
    echo "Error: No se pudo conectar a MySQL." . PHP_EOL;
    echo "Error de depuración: " . mysqli_connect_errno() . PHP_EOL;
    echo "Error de depuración: " . mysqli_connect_error() . PHP_EOL;
    exit;
} else {
    echo "Conexión exitosa<br><br>";
}

// 3. Definimos la consulta SQL
$sql = "SELECT ID_Alumno, MatriculaAlu, Nombre,SegundoNombre, ApellidoP, ApellidoM, Edad, Sexo, Telefono,FechaRegistro FROM Alumnos";
$resultado = mysqli_query($enlace, $sql);

// 4. Verificamos si la consulta fue exitosa y si hay registros
if ($resultado && mysqli_num_rows($resultado) > 0) {
    echo "<h2>Lista de Alumnos</h2>";
    echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
    echo "<tr>
            <th>ID</th>
            <th>Matrícula</th>
            <th>Nombre Completo</th>
            <th>Edad</th>
            <th>Sexo</th>
            <th>Telefono</th>
             <th>Fecha Registro</th>
          </tr>";

    // 5. Recorremos cada fila
    while($fila = mysqli_fetch_assoc($resultado)) {
        echo "<tr>";
        echo "<td>" . $fila['ID_Alumno'] . "</td>";
        echo "<td>" . $fila['MatriculaAlu'] . "</td>";
        echo "<td>" . $fila['Nombre'] ." " .($fila['SegundoNombre'] ?? " "). " ".$fila['ApellidoP'] . " " . $fila['ApellidoM'] . "</td>";
        echo "<td>" . $fila['Edad'] . "</td>";
        echo "<td>" . $fila['Sexo'] . "</td>";
        echo "<td>" . $fila['Telefono'] . "</td>";
              echo "<td>" . $fila['FechaRegistro'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "No se encontraron alumnos registrados o hubo un error en la consulta: " . mysqli_error($enlace);
}

// 6. Cerramos la conexión
mysqli_close($enlace);
?>