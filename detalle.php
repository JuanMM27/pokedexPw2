<?php
require_once "MyDatabase.php";

if (!isset($_GET["id"])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET["id"]);

$config = parse_ini_file("config.ini");
$conexion = new MyDatabase(
    $config["host"],
    $config["user"],
    $config["pass"],
    $config["database"]
);

$sql = "SELECT p.ID, p.NumeroIdentificador, p.Nombre, p.Imagen, p.Descripcion, t.nombre AS Tipo, t.icono
        FROM pokemons p
        LEFT JOIN tipo_pokemons tp ON p.id = tp.idPokemon
        LEFT JOIN tipo t ON t.id = tp.idTipo
        WHERE p.ID = $id";

$resultado = $conexion->query($sql);

$pokemon = "";
$tipos = [];
if ($resultado) {
    while ($fila = $resultado->fetch_assoc()) {
        if (!$pokemon) {
            $pokemon = [
                "ID" => $fila["ID"],
                "NumeroIdentificador" => $fila["NumeroIdentificador"],
                "Nombre" => $fila["Nombre"],
                "Imagen" => $fila["Imagen"],
                "Descripcion" => $fila["Descripcion"]
            ];
        }
        if (!empty($fila["icono"])) {
            $tipos[] = $fila["icono"];
        }
    }
}

$conexion->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php
            echo htmlspecialchars($pokemon["Nombre"]);
        ?>
    </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <?php
    if ($pokemon) {
        echo "<div class='card shadow p-4'>";
        echo "  <div class='row align-items-center'>";
        echo "      <div class='col-md-4 text-center'>";
        echo "          <img src='./assets/" . $pokemon['Imagen']. "' class='img-fluid' alt='" . $pokemon['Nombre'] . "'>";
        echo "      </div>";
        echo "      <div class='col-md-8'>";
        echo "          <h1>#" . $pokemon['NumeroIdentificador'] . " - " . $pokemon['Nombre'] . "</h1>";
        echo "          <p>" . $pokemon['Descripcion'] . "</p>";
        echo "          <div class='d-flex gap-2'>";
        foreach ($tipos as $tipo) {
            echo "<img src='./assets/tipos/" . $tipo . "' style='width:50px;'>";
        }
        echo "          </div>";
        echo "      </div>";
        echo "  </div>";
        echo "</div>";
    } else {
        echo "<div class='alert alert-danger'>Pokémon no encontrado.</div>";
    }
    ?>
    <a href="index.php" class="btn btn-secondary mt-3">Volver a la pokedex</a>
</div>
</body>
</html>
