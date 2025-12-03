<?php
session_start();
if(!isset($_SESSION['user'])) header("location: ../index.php");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<title>agregar</title>
</head>
<body>

<div class="container mt-4">
    <h3>agregar producto</h3>
    <form method="post" action="insertar.php">
        <input type="text" name="nombre" class="form-control mb-2" placeholder="nombre" required>
        <input type="number" name="precio" class="form-control mb-2" placeholder="precio" required>
        <input type="number" name="stock" class="form-control mb-2" placeholder="stock" required>
        <button class="btn btn-success">guardar</button>
    </form>
</div>

</body>
</html>

