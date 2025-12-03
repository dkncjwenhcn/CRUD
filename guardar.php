<?php
include '../conexion.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $nombre   = $_POST['nombre'];
    $precio   = $_POST['precio'];
    $stock = $_POST['stock'];

    $sql = "INSERT INTO productos (nombre, precio, stock)
            VALUES ('$nombre', '$precio', '$stock')";

    if($conexion->query($sql)){
        header("Location: listar.php");
        exit();
    } else {
        echo "Error al insertar: " . $conexion->error;
    }
}
?>
