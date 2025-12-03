<?php
// Mostrar errores para depuración
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Conexión a la base de datos usando usuario de phpMyAdmin
$conexion = new mysqli("localhost", "adminphp", "TuContraseñaSegura123", "panaderia");

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>


