<?php
session_start();
if(!isset($_SESSION['user'])) header("location: index.php");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<title>inicio</title>
</head>

<body>
<nav class="navbar navbar-light bg-white shadow-sm">
    <div class="container d-flex justify-content-between">
        <span>bienvenido <?= $_SESSION['user'] ?></span>
        <a href="logout.php" class="btn btn-outline-danger btn-sm">salir</a>
    </div>
</nav>

<div class="container mt-4 text-center">
    <h3>panel principal</h3>
    <a href="panel.php" class="btn btn-primary mt-3">ir al inventario</a>
</div>

</body>
</html>
