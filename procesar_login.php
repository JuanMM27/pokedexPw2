<?php
require_once 'MyDatabase.php';
session_start();

if($_SERVER["REQUEST_METHOD"] === "POST"){
    $usuario = $_POST["usuario"];
    $password = $_POST["password"];
    $correo = $_POST["correo"];

    $config = parse_ini_file("config.ini");
    $conexion = new MyDatabase(
        $config["host"],
        $config["user"],
        $config["pass"],
        $config["database"]
    );

    $stmt = $conexion->getConnection()->prepare("SELECT id, usuario, password, correo, esAdmin FROM usuarios WHERE correo = ? AND usuario = ?");
    $stmt->bind_param("ss", $correo, $usuario);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($usuario_db = $result->fetch_assoc()) {
        if (password_verify($password, $usuario_db["password"])) {
            $_SESSION["id"] = $usuario_db["id"];
            $_SESSION["usuario"] = $usuario_db["usuario"];
            $_SESSION["esAdmin"] = $usuario_db["esAdmin"];
            header("Location: index.php");
            exit;
        } else {
            $_SESSION["error"] = "Contraseña incorrecta";
            header("Location: login.php");
            exit;
        }
    } else {
        $_SESSION["error"] = "Usuario o correo incorrecto";
        header("Location: login.php");
        exit;
    }
}
?>
