<?php
include __DIR__ . '/../conexion.php';

$sql = "SELECT * FROM productos";
$res = $conexion->query($sql);
?>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>id</th>
            <th>producto</th>
            <th>precio</th>
            <th>stock</th>
        
        </tr>
    </thead>
    <tbody>
    <?php while($row = $res->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['nombre'] ?></td>
            <td><?= $row['precio'] ?></td>
            <td><?= $row['stock'] ?></td>
            <td>
                <a href="inventario/editar.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">editar</a>
                <a href="inventario/eliminar.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">eliminar</a>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>





