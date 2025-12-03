<?php
include '../conexion.php';

if (!isset($_GET['id'])) {
    die("ID no proporcionado");
}

$id = intval($_GET['id']);

$consulta = $conexion->query("SELECT * FROM productos WHERE id = $id");
$producto = $consulta->fetch_assoc();

if (!$producto) {
    die("Producto no encontrado");
}
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <title>editar producto</title>
</head>
<body class="p-4">

<div class="container">
    <h3 class="mb-4">editar producto</h3>

    <form action="actualizar.php" method="post">
        
        <input type="hidden" name="id" value="<?php echo $producto['id']; ?>">

        <div class="mb-3">
            <label>nombre</label>
            <input type="text" name="nombre" class="form-control" 
                   value="<?php echo $producto['nombre']; ?>" required>
        </div>

        <div class="mb-3">
            <label>precio</label>
            <input type="number" step="0.01" name="precio" class="form-control" 
                   value="<?php echo $producto['precio']; ?>" required>
        </div>

        <div class="mb-3">
            <label>cantidad</label>
            <input type="number" name="stock" class="form-control" 
                   value="<?php echo $producto['stock']; ?>" required>
        </div>

        <button class="btn btn-primary">guardar cambios</button>
        <a href="../panel.php" class="btn btn-secondary">volver</a>
    </form>
</div>

</body>
</html>






