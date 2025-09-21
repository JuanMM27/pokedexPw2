<?php
require_once "MyDatabase.php";
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['usuario'];
    $correo = $_POST['correo'];
    $password = $_POST['password'];

    $config = parse_ini_file("config.ini");
    $conexion = new MyDatabase(
        $config["host"],
        $config["user"],
        $config["pass"],
        $config["database"]
    );

    $usuario_existente = $conexion->query(
        "SELECT id FROM usuarios WHERE usuario = '".$conexion->escape_string($usuario)."' OR correo = '".$conexion->escape_string($correo)."' LIMIT 1"
    );

    if ($usuario_existente->num_rows > 0) {
        $_SESSION['error_registro'] = "El usuario o correo ya está registrado.";
        header("Location: registrar.php");
        exit();
    }

    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    $esAdmin = isset($_POST['esAdmin']) ? 1 : 0;

    $conexion->query(
        "INSERT INTO usuarios (usuario, correo, password, esAdmin) VALUES (
            '".$conexion->escape_string($usuario)."',
            '".$conexion->escape_string($correo)."',
            '".$password_hash."',
            $esAdmin
        )"
    );

    $_SESSION['exito_registro'] = "Cuenta creada correctamente. Ahora podés iniciar sesión.";
    header("Location: registrar.php");
    exit();
}
?>
