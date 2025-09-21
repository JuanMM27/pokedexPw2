<?php
require_once "MyDatabase.php";

$config = parse_ini_file("config.ini");

$conexion = new MyDatabase(
    $config["host"],
    $config["user"],
    $config["pass"],
    $config["database"]
);

if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["id"])){//Si hay un verbo http que diga post y exista un id
    $id = intval($_POST["id"]);//Parsea el id
    if($conexion->borrar("pokemons", "ID", $id)){
        header("Location: index.php");//Devuelve al index despues de borrar
        exit;
    }
}

$conexion->close();

