<?php
session_start();
include 'conexion.php';

$error = "";

if($_SERVER["REQUEST_METHOD"] === "POST") {
    $user = $_POST['user'];
    $pass = $_POST['pass'];

    // Ajustar columna correcta 'usuario' y 'pass'
    $sql = "SELECT * FROM usuarios WHERE usuario='$user' AND pass='$pass'";
    $result = $conexion->query($sql);

    if($result->num_rows > 0){
        $_SESSION['user'] = $user;
        header("location: home.php");
        exit;
    } else {
        $error = "Datos incorrectos";
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<title>Login</title>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="col-md-4 mx-auto p-4 bg-white shadow rounded">
        <h4 class="mb-3">Login</h4>

        <?php if($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="post">
            <input type="text" name="user" placeholder="Usuario" class="form-control mb-2" required>
            <input type="password" name="pass" placeholder="Contraseña" class="form-control mb-3" required>
            <button class="btn btn-primary w-100">Entrar</button>
        </form>
    </div>
</div>

</body>
</html>

