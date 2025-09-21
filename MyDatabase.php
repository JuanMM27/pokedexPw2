<?php

class MyDatabase{
    private $conexion;
    public function __construct($host, $user, $pass, $db){
        $this->conexion = new mysqli($host, $user, $pass, $db);
    }

    public function getConnection(){
        return $this->conexion;
    }

    public function escape_string($string) {
        return $this->conexion->real_escape_string($string);
    }
    public function query($query){
        return $this->conexion->query($query);
    }

    public function close(){
        $this->conexion->close();
    }

    public function borrar($table, $column, $value){
        $sql = "DELETE FROM $table WHERE $column = ?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("i", $value);//Bindea que el parametro va a ser un entero
        $resultado = $stmt->execute();
        $stmt->close();
        return $resultado;//Devuelve si fue borrado exitosamente o no, para el php
    }

    public function guardarPokemon($numeroIdentificador, $nombre, $imagenTmp, $imagen, $tipo1, $tipo2, $descripcion){
        $resultado = "false";
        $rutaDestino = __DIR__. "./assets/" . $imagen;
        if(move_uploaded_file($imagenTmp, $rutaDestino)){
            $sql = "INSERT INTO pokemons (NumeroIdentificador, Nombre, Imagen, Tipo1, Tipo2, Descripcion) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $this->conexion->prepare($sql);
            $stmt->bind_param("isssss", $numeroIdentificador,$nombre, $imagen, $tipo1, $tipo2, $descripcion);
            $resultado = $stmt->execute();
            $idPokemon = $stmt->insert_id;
            $stmt->close();

            $stmt = $this->conexion->prepare("INSERT INTO tipo_pokemons (idPokemon, idTipo) VALUES (?, ?)");
            $stmt -> bind_param("ii", $idPokemon, $tipo1);
            $stmt->execute();
            if($tipo2){
                $stmt->bind_param("ii", $idPokemon, $tipo2);
                $stmt->execute();
            }
            $stmt->close();
        }
        return $resultado;
    }

    public function modificarPokemon($idPokemon, $numeroIdentificador, $nombre, $imagenTmp, $imagen, $tipo1, $tipo2, $descripcion){
        if($imagenTmp !== "" && $imagen !== ""){
            $rutaDestino = __DIR__ . "/assets/" . $imagen;
            if(move_uploaded_file($imagenTmp, $rutaDestino)){
                $sql = "UPDATE pokemons SET NumeroIdentificador=?, Nombre=?, Imagen=?, Descripcion=? WHERE ID=?";
                $stmt = $this->conexion->prepare($sql);
                $stmt->bind_param("isssi", $numeroIdentificador, $nombre, $imagen, $descripcion, $idPokemon);
            } else {
                return false;
            }
        } else {
            $sql = "UPDATE pokemons SET NumeroIdentificador=?, Nombre=?, Descripcion=? WHERE ID=?";
            $stmt = $this->conexion->prepare($sql);
            $stmt->bind_param("issi", $numeroIdentificador, $nombre, $descripcion, $idPokemon);
        }

        $resultado = $stmt->execute();
        $stmt->close();
        if(!$resultado){
            return false;
        }

        $stmt = $this->conexion->prepare("DELETE FROM tipo_pokemons WHERE idPokemon=?");//Borra las foraneas para crear las relaciones de tipos de nuevo
        $stmt->bind_param("i", $idPokemon);
        $stmt->execute();
        $stmt->close();


        //Insertamos tipo1 y si existe tipo2
        $stmt = $this->conexion->prepare("INSERT INTO tipo_pokemons (idPokemon, idTipo) VALUES (?, ?)");
        $stmt->bind_param("ii", $idPokemon, $tipo1);
        $stmt->execute();
        if($tipo2){
            $stmt->bind_param("ii", $idPokemon, $tipo2);
            $stmt->execute();
        }
        $stmt->close();

        return true;
    }

}
