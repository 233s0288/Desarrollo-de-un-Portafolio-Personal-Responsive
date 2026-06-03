<?php
// 1. Incluimos la conexión
include("includes/database/conexion.php");
include("includes/database/querys.php");


$resultado = mysqli_query($enlace, $query);
?>

<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trabajando con Div </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" type="text/css" href="assets/css/style.css">

</head>

<body>
    <div class="header">
        <h1>CRUD Productos</h1>
    </div>
    <div class="container">

        <div class="list-group">
            <ul>
                <li>Matemáticas</li>
                <li>Física</li>
                <li>Algebra Lineal</li>
                <li>Matemáticas Discretas</li>
            </ul>
        </div>
        <div class="article">
            <div class="button">
                <button type="button" class="btn btn-primary" id="openModalBtn">
                    Registrar Producto
                </button>

            </div>
            <table class="table table-primary">
                <thead>
                    <tr>
                        <th>Codigo Producto</th>
                        <th>Nombre Producto</th>
                        <th>Costo</th>
                        <th>Descripción</th>
                        <th><i class="bi bi-arrow-repeat"></i></th>
                        <th><i class="bi bi-trash"></i></th>
                    </tr>

                </thead>
                <?php
                while ($fila = mysqli_fetch_array($resultado)) {
                    ?>
                    <tr class="table table-light">
                        <td>
                            <?php echo $fila['codigoProducto']; ?>
                        </td>
                        <td>
                            <?php echo $fila['nombreProducto']; ?>
                        </td>
                        <td>
                            <?php echo $fila['costo']; ?>
                        </td>
                        <td>
                            <?php echo $fila['descripcion']; ?>
                        </td>
                    </tr>
                    <?php
                }
                ?>
                <tbody>

            </table>
        </div>

    </div>
    <div class="footer">
        <p>Footer de mi pagina</p>
    </div>

    <div id="modalContainer"></div>

    <script src="assets/js/modal-script.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>