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
    $numero = $_POST["numeroIdentificador"];
    $nombre = $_POST["Nombre"];
    $tipo1 = $_POST["Tipo1"];
    $tipo2 = (!empty($_POST["Tipo2"])) ? $_POST["Tipo2"] : "";
    $descripcion = $_POST["Descripcion"];

    $nombreImagen = basename($_FILES["imagen"]["name"]);//Guardamos el nombre base + la extension
    $imagenTmp = $_FILES["imagen"]["tmp_name"];
    $checkNombre = $conexion->query("SELECT ID FROM pokemons WHERE Nombre = '$nombre'");
    $checkNumeroIdentificador = $conexion->query("SELECT ID FROM pokemons WHERE NumeroIdentificador = '$numero'");

    if($checkNumeroIdentificador->num_rows > 0){//Si esto se cumple es porque la query me trajo un duplicado
        header("Location: crear.php?error=numero");
        exit();
    }
    if($checkNombre->num_rows > 0){//Si esto se cumple es porque la query trajo duplicado
        header("Location: crear.php?error=nombre");
    }



    if($conexion->guardarPokemon($numero, $nombre, $imagenTmp, $nombreImagen, $tipo1, $tipo2, $descripcion)){
        header("Location: index.php");
    }else{
        header("Location: crear.php?error=error");
    }

}
