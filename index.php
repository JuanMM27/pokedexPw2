<?php
require_once "MyDatabase.php";
require_once "eliminar.php";

session_start();
if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit();
}
//Hacemos una validacion a ver si la busqueda trae algun filtro
$buscar = isset($_GET["buscar"]) ? $_GET["buscar"] : "";

$esAdmin = $_SESSION["esAdmin"] == 1;

$config = parse_ini_file("config.ini");

$conexion = new MyDatabase(
        $config["host"],
        $config["user"],
        $config["pass"],
        $config["database"]
);

$sql = "SELECT
            p.ID,
            p.NumeroIdentificador,
            p.Nombre,
            p.Imagen,
            t.nombre,
            t.icono
        FROM pokemons p
        LEFT JOIN tipo_pokemons tp ON p.id = tp.idPokemon
        LEFT JOIN tipo t ON t.id = tp.idTipo";

if ($buscar != "") {
    $sql .= " WHERE p.Nombre LIKE '%" . $buscar . "%'
               OR p.NumeroIdentificador LIKE '%" . $buscar . "%'
                OR t.nombre LIKE '%" . $buscar . "%'";
}
$sql .= " ORDER BY p.NumeroIdentificador, t.id"; //Ordenamos por numero de pokemon y por tipos

$datos = $conexion->query($sql);
$conexion->close();

$pokemons = [];
while ($pokemon = $datos->fetch_assoc()) {
    $id = $pokemon["ID"];
    if (!isset($pokemons[$id])) {
        $pokemons[$id] = [
                "ID" => $id,
                "NumeroIdentificador" => $pokemon["NumeroIdentificador"],
                "Nombre" => $pokemon["Nombre"],
                "Imagen" => $pokemon["Imagen"],
                "Tipos" => []
        ];
    }
    if ($pokemon['icono']) {
        $pokemons[$id]['Tipos'][] = $pokemon['icono'];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pokemons</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<header class="bg-white shadow-sm mb-4">
    <div class="container d-flex justify-content-between align-items-center py-3">
        <div class="d-flex align-items-center gap-2">
            <img src="./assets/pokedex.png" alt="Pokedex Logo" style="height: 40px; width: auto">
            <h1 class="h4 mb-0">Pokedex</h1>
        </div>

        <nav class="d-flex align-items-center gap-3">
            <form method="GET" action="" class="d-flex gap-1">
                <input type="text" name="buscar" class="form-control" placeholder="Buscar por nombre, número o tipo"
                       value="<?php echo htmlspecialchars($buscar); ?>">
                <button class="btn btn-outline-primary" type="submit">Buscar</button>
            </form>

            <a class="btn btn-outline-danger" href="logout.php">Cerrar sesión</a>
        </nav>
    </div>
</header>

<main class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3">Pokemons</h1>
        <?php
        if ($esAdmin) {
            echo '<a href="crear.php" class="btn btn-primary">Crear Pokemon</a>';
        } else {
            echo '<a href="crear.php" class="btn btn-primary disabled" aria-disabled="true">Crear Pokemon</a>';
        }
        ?>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle text-center">
            <thead class="table-dark">
            <tr>
                <th scope="col">#</th>
                <th scope="col">Nombre</th>
                <th scope="col">Imagen</th>
                <th scope="col">Tipos</th>
                <th scope="col">Acciones</th>
            </tr>
            </thead>
            <tbody>
            <?php
            foreach ($pokemons as $pokemon) {
                echo '<tr>';

                echo '<td>' . $pokemon["NumeroIdentificador"] . '</td>';
                echo "<td><a style='text-decoration: none; color: #000000' href='detalle.php?id=" . $pokemon['ID'] . "'>" . $pokemon['Nombre'] . "</a></td>";
                echo '<td><img src="./assets/' . $pokemon["Imagen"] . '" class="img-thumbnail" style="width:80px;" alt="' . $pokemon["Nombre"] . '"></td>';

                echo '<td>';
                if (!empty($pokemon['Tipos'][0])) {
                    echo '<img src="./assets/tipos/' . $pokemon['Tipos'][0]. '" style="width:40px;" alt="">';
                }
                if (!empty($pokemon['Tipos'][1])) {
                    echo '<img src="./assets/tipos/' . $pokemon['Tipos'][1] . '" style="margin-left: 1em ;width:40px;" alt="">';
                }
                echo '</td>';

                echo '<td>';
                echo '<div class="d-flex justify-content-center gap-2">';
                if ($esAdmin) {
                    echo '<a href="modificar.php?id=' . $pokemon['ID']. '" class="btn btn-sm btn-warning">Modificar</a>';
                    echo '<form method="post" action="eliminar.php" style="display:inline-block;margin:0;">';
                    echo '<input type="hidden" name="id" value="' .$pokemon['ID'] . '">';
                    echo '<button type="submit" class="btn btn-sm btn-danger">Eliminar</button>';
                    echo '</form>';
                } else {
                    echo '<a href="modificar.php?id=' . $pokemon['ID'] . '" class="btn btn-sm btn-secondary disabled" aria-disabled="true">Modificar</a>';
                    echo '<form method="post" action="eliminar.php" style="display:inline-block;margin:0;">';
                    echo '<input type="hidden" name="id" value="' . $pokemon['ID'] . '">';
                    echo '<button type="submit" class="btn btn-sm btn-secondary disabled" disabled>Eliminar</button>';
                    echo '</form>';
                }
                echo '</div>';
                echo '</td>';

                echo '</tr>';
            }
            ?>
            </tbody>
        </table>
    </div>
</main>
</body>
</html>