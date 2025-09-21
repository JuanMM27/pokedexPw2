<?php
require_once "MyDatabase.php";
session_start();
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
    <title>Registro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-primary text-white">

<h1 class="text-center mt-2">Crear cuenta</h1>

<form method="POST" action="procesar_registro.php" class="card container mt-5 p-4" style="max-width: 400px;">
    <?php
    if(isset($_SESSION["error_registro"])){
        echo "<div class='alert alert-danger'>".$_SESSION["error_registro"]."</div>";
        unset($_SESSION["error_registro"]);
    }
    if(isset($_SESSION["exito_registro"])){
        echo "<div class='alert alert-success'>".$_SESSION["exito_registro"]."</div>";
        unset($_SESSION["exito_registro"]);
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

    <div class="mb-3 form-check">
        <input type="checkbox" name="esAdmin" class="form-check-input" id="esAdmin">
        <label class="form-check-label" for="esAdmin">Admin</label>
    </div>

    <button type="submit" class="btn btn-primary">Registrarse</button>

    <div class="mt-3 text-center">
        <a href="login.php" class="btn btn-secondary">Volver a iniciar sesión</a>
    </div>
</form>

</body>
</html>
