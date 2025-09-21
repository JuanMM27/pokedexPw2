<?php
require_once "MyDatabase.php";
require_once "procesar_login.php";
$config = parse_ini_file("config.ini");
$conexion = new MyDatabase(
    $config["host"],
    $config["user"],
    $config["pass"],
    $config["database"]
);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white">
<h1 class="text-center mt-2">Iniciar sesion</h1>

<form method="POST" action="procesar_login.php" class="card container mt-5 p-4" style="max-width: 400px;">
    <?php
        if(isset($_SESSION["error"])){
            echo "<div class='alert alert-danger'>".$_SESSION["error"]."</div>";
            unset($_SESSION["error"]);//Para que cuando recargue no se vea
        }
    ?>
    <div class="mb-3">
        <label for="usuario" class="form-label">Usuario</label>
        <input type="text" name="usuario" class="form-control" required>
    </div>
    <div class="mb-3">
        <label for="correo" class="form-label">Correo</label>
        <input type="email" name="correo" class="form-control" required>
    </div>
    <div class="mb-3">
        <label for="password" class="form-label">Contraseña</label>
        <input type="password" name="password" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Iniciar</button>
    <div class="mt-3 text-center">
        <a href="registrar.php" class="btn btn-secondary">Registrarse</a>
    </div>
</form>
</body>
</html>


