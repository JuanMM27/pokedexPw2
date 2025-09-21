<?php
require_once "MyDatabase.php";
$config = parse_ini_file("config.ini");

$conexion = new MyDatabase(
    $config["host"],
    $config["user"],
    $config["pass"],
    $config["database"]
);

$id = intval($_GET["id"]);//hacemos intval para que la query lo reconozca como entero
$result = $conexion->query("SELECT * FROM pokemons WHERE ID='$id'");
$pokemon = $result->fetch_assoc();
$tipos_query = $conexion->query("
    SELECT t.id, t.nombre, t.icono
    FROM tipo_pokemons tp
    LEFT JOIN tipo t ON t.id = tp.idTipo
    WHERE tp.idPokemon = '$id'
    ORDER BY t.id");
$todosLosTiposResult = $conexion->query("SELECT ID, nombre FROM tipo ORDER BY ID");


$tipos = [];//Array auxiliar para guardar los tipos a modificar
while($tipo = $tipos_query->fetch_assoc()){
    $tipos[] = $tipo["id"];
}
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
                    <h3 class="mb-0">Modificar Pokemon</h3>
                </div>

                <div class="card-body p-4">
                    <form method="post" action="guardar_modificar.php" enctype="multipart/form-data">
                        <!--Aca vamos a poner un div oculto para poder indicarle al usuario cuando se equivoco completando el formulario-->
                        <?php
                        if(isset($_GET['error']) && isset($_GET['id'])){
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
                            <?php
                            echo "<input type='hidden' name='ID' value='{$pokemon['ID']}'>";
                            echo "<input type='number' name='NumeroIdentificador' value='{$pokemon['NumeroIdentificador']}' class='form-control' required>"?>
                        </div>
                        <div class="mb-3">
                            <label for="Nombre" class="form-label">Nombre</label>
                            <?php echo "<input type='text' name='Nombre' value='{$pokemon['Nombre']}' class='form-control' required>"; ?>
                        </div>
                        <div class="mb-3">
                            <label for="imagen" class="form-label">Imagen</label>
                            <?php echo "<input type='file' name='imagen' class='form-control' accept='.jpg, .jpeg, .png, .gif' value='{$pokemon['Imagen']}'>";
                            echo "<img class='form-label' style='max-width: 300px; max-height: 400px; object-fit: contain' src='./assets/{$pokemon['Imagen']}'>"?>
                        </div>
                        <div class="mb-3">
                            <label for="Tipo1" class="form-label">Tipo1</label>
                            <select name="Tipo1" class="form-select" required id="Tipo1">
                                <?php
                                foreach ($todosLosTiposResult as $tipo){
                                    echo '<option value="' . $tipo['ID'] . '" '. ((isset($tipos[0]) && $tipos[0] == $tipo['ID']) ? 'selected' : '').'>';//Si el id de la posicion 0 coincide, lo marca como seleccionado
                                    echo $tipo['nombre'] ."</option>";
                                }?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="Tipo2" class="form-label">Tipo2</label>
                            <select name="Tipo2" class="form-select" id="Tipo2">
                                <option value="">-- Ninguno --</option>
                                <?php
                                foreach ($todosLosTiposResult as $tipo){
                                    echo '<option value="' . $tipo['ID'] . '" '. ((isset($tipos[1]) && $tipos[1] == $tipo['ID']) ? 'selected' : '').'>';//Si el id de la posicion 0 coincide, lo marca como seleccionado
                                    echo $tipo['nombre'] ."</option>";
                                }?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="Descripcion" class="form-label">Descripcion</label>
                            <?php echo "<input type='text' class='form-control' value='{$pokemon['Descripcion']}' name='Descripcion' required>"?>
                        </div>
                        <button type="submit" class="btn btn-success">Modificar Pokemon</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
</body>
</html>