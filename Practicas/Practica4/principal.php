<?php
require_once 'includes/database/conexion.php';
require_once 'backend/productos/select.php';
require_once 'backend/productos/insert.php';

$productos = obtenerProductos($enlace);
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

    <link rel="stylesheet" href="assets/css/style.css">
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
            <?php if (count($productos) > 0): ?>
                <table class="table table-primary">
                    <tr>
                        <th>Codigo Producto</th>
                        <th>Nombre Producto</th>
                        <th>Costo</th>
                        <th>Descripción</th>
                        <th>Actualizar</th>
                        <th>Eliminar</th>
                    </tr>
                    <?php foreach ($productos as $producto): ?>
                        <tr class="table table-light">
                            <td>
                                <?php echo $producto['codigoProducto']; ?>
                            </td>
                            <td>
                                <?php echo $producto['nombreProducto']; ?>
                            </td>
                            <td>
                                <?php echo $producto['costo']; ?>
                            </td>
                            <td>
                                <?php echo $producto['descripcion']; ?>
                            </td>
                            <td>
                                <button type="button" class="btn btn-warning btnActualizar" 
                                    data-codigo="<?php echo $producto['codigoProducto']; ?>"
                                    data-nombre="<?php echo htmlspecialchars($producto['nombreProducto'], ENT_QUOTES); ?>"
                                    data-costo="<?php echo $producto['costo']; ?>"
                                    data-descripcion="<?php echo htmlspecialchars($producto['descripcion'], ENT_QUOTES); ?>">
                                    Actualizar
                                </button>
                            </td>
                            <td>
                                <button type="button" class="btn btn-danger btnEliminar" 
                                    data-codigo="<?php echo $producto['codigoProducto']; ?>">
                                    Eliminar
                                </button>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php else: ?>
                <p>No hay productos disponibles.</p>
            <?php endif; ?>

        </div>


    </div>
    <div class="footer">
        <p>Footer de mi pagina</p>
    </div>

    <div id="modalContainer"></div>
 

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <script src="assets/js/modal-script.js"></script>
    <script src="assets/js/modal-update-script.js"></script>
    <script src="assets/js/modal-delete-script.js"></script>
</body>

</html>