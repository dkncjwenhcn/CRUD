<?php
session_start();
if(!isset($_SESSION['user'])) header("location: index.php");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<title>panel panaderia</title>
</head>
<body>

<nav class="navbar navbar-light bg-white shadow-sm">
  <div class="container d-flex justify-content-between">
    <span class="navbar-brand">panaderia</span>
    <span><?= $_SESSION['user'] ?></span>
    <a href="logout.php" class="btn btn-outline-danger btn-sm">salir</a>
  </div>
</nav>

<div class="container mt-4">
    <div class="d-flex justify-content-between mb-3">
        <h3>inventario</h3>
        <a href="inventario/agregar.php" class="btn btn-success">agregar producto</a>
    </div>

    <?php include 'inventario/listar.php'; ?>
</div>

</body>
</html>


