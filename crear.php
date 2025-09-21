<?php
require_once "MyDatabase.php";
require_once "eliminar.php";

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
    <title>Pokemon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark">
<section class="container mt-5">
    <div class="row justify-content-center">
        <div class="cod-md-8 col-lg-6">
            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-header bg-primary text-white text-center">
                    <h3 class="mb-0">Crear Pokemon</h3>
                </div>

                <div class="card-body p-4">
                    <form method="post" action="guardar.php" enctype="multipart/form-data">
                        <!--Aca vamos a poner un div oculto para poder indicarle al usuario cuando se equivoco completando el formulario-->
                        <?php
                        if(isset($_GET['error'])){
                            echo "<div class='alert alert-danger text-center'>";
                            if ($_GET['error'] === "nombre"){
                                echo "Error: El nombre ya esta en uso</div>";
                            }else if($_GET['error'] === "numero"){
                                echo "Error: El numero identificador ya esta en uso</div>";
                            }else{
                                echo "Ocurrio un error al cargar el pokemon </div>";
                            }
                        }
                        ?>

                        <div class="mb-3">
                            <label for="numeroIdentificador" class="form-label">Numero Identificador</label>
                            <input type="number" name="numeroIdentificador" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="Nombre" class="form-label">Nombre</label>
                            <input type="text" name="Nombre" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="Imagen" class="form-label">Imagen</label>
                            <input type="file" name="imagen" class="form-control" accept=".jpg, .jpeg, .png, .gif"
                                   required>
                        </div>
                        <div class="mb-3">
                            <label for="Tipo1" class="form-label">Tipo 1</label>
                            <select name="Tipo1" class="form-select" required id="Tipo1">
                                <?php
                                $tipos = $conexion->query("SELECT * FROM tipo");
                                while ($tipoAux = $tipos->fetch_assoc()) {
                                    echo "<option value='$tipoAux[ID]'>$tipoAux[nombre]</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="Tipo2" class="form-label">Tipo 2</label>
                            <select name="Tipo2" class="form-select" id="Tipo2">
                                <option value=""></option>
                                <?php
                                $tipos = $conexion->query("SELECT * FROM tipo");
                                while ($tipoAux = $tipos->fetch_assoc()) {
                                    echo "<option value='$tipoAux[ID]'>$tipoAux[nombre]</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="Descripcion" class="form-label">Descripcion</label>
                            <input type="text" class="form-control" name="Descripcion" required>
                        </div>
                        <button type="submit" class="btn btn-success">Cargar Pokemon</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>


</body>
</html>
