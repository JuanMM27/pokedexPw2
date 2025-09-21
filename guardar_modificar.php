<?php

require_once "MyDatabase.php";
$config = parse_ini_file("config.ini");

$conexion = new MyDatabase(
    $config["host"],
    $config["user"],
    $config["pass"],
    $config["database"]
);

if($_SERVER["REQUEST_METHOD"] === "POST"){

    $id = intval($_POST["ID"]);
    $numeroIdentificador = intval($_POST["NumeroIdentificador"]);
    $nombre = $_POST["Nombre"];
    $descripcion = $_POST["Descripcion"];

    $imagen = "";
    $imagenTmp = "";
    if(isset($_FILES["Imagen"]) && $_FILES["Imagen"]["error"] === UPLOAD_ERR_OK){
        $imagen = $_FILES["Imagen"]["name"];
        $imagenTmp = $_FILES["Imagen"]["tmp_name"];
    }

    $tipo1 = isset($_POST["Tipo1"]) ? intval($_POST["Tipo1"]) : "";
    $tipo2 = isset($_POST["Tipo2"]) ? intval($_POST["Tipo2"]) : "";
    $checkNumeroIdentificador = $conexion->query("SELECT ID FROM pokemons WHERE NumeroIdentificador = '$numeroIdentificador' AND ID <> '$id'");
    $checkNombre = $conexion->query("SELECT Nombre FROM pokemons WHERE Nombre = '$nombre' AND ID <> '$id'");

    if($checkNumeroIdentificador->num_rows > 0){
        header("Location: modificar.php?id=$id&error=numero");
        exit;
    }
    if($checkNombre->num_rows > 0){
        header("Location: modificar.php?id=$id&error=nombre");
        exit;
    }



    $modify = $conexion->modificarPokemon($id, $numeroIdentificador, $nombre, $imagenTmp, $imagen, $tipo1, $tipo2, $descripcion);

    if($modify){
        header("Location: index.php");
        exit;
    } else {
        header("Location: crear.php?error=error");
    }
}

$conexion->close();