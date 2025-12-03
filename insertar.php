<?php
include '../conexion.php';

// Revisar si el formulario envió los datos
if(isset($_POST['nombre']) && isset($_POST['stock']) && isset($_POST['precio'])) {

    $nombre = $_POST['nombre'];
    $stock= $_POST['stock'];
    $precio = $_POST['precio'];

    // Consulta INSERT usando la tabla y columnas correctas
    $sql = "INSERT INTO productos (nombre, stock, precio) VALUES ('$nombre', '$stock', '$precio')";

    if($conexion->query($sql)){
        echo "<p style='color:green;'>Producto insertado correctamente</p>";
    } else {
        echo "<p style='color:red;'>Error: " . $conexion->error . "</p>";
    }

} else {
    echo "<p style='color:red;'>Faltan datos del formulario</p>";
}
?>




