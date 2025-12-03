<?php
include '../conexion.php';

$id = $_GET['id'];

$sql = "DELETE FROM productos WHERE id=$id";

$conexion->query($sql);

header("location: ../panel.php");
?>

