<?php
include_once ("../Controlador/ConexionBD.php");
$miConexion = new ConexionBD();

try {
    $conexion = $miConexion->ObtenerConexion();


    $totalRegistrosStmt = $conexion->query("SELECT COUNT(*) FROM obtener_barrios()");
    $totalRegistros = $totalRegistrosStmt->fetchColumn();


    $registrosPorPagina = 15;


    $totalPaginas = ceil($totalRegistros / $registrosPorPagina);


    $paginaActual = isset($_GET['pagina']) ? (int) $_GET['pagina'] : 1;


    $offset = ($paginaActual - 1) * $registrosPorPagina;


    $stmt = $conexion->prepare("SELECT * FROM obtener_barrios() LIMIT :limit OFFSET :offset");
    $stmt->bindParam(':limit', $registrosPorPagina, PDO::PARAM_INT);
    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $barrios = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error al ejecutar: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Barrios</title>
    <link rel="stylesheet" href="../Bootstrap/css/bootstrap.min.css">
</head>
<style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        background-color: #f4f4f4;
    }

    .navbar-custom {
        background-color: #333;
    }

    .navbar-custom .navbar-nav .nav-link {
        color: #f2f2f2;
    }

    .navbar-custom .navbar-nav .nav-link:hover,
    .navbar-custom .navbar-nav .dropdown:hover .nav-link {
        background-color: #ddd;
        color: black;
    }

    .navbar-custom .navbar-nav .dropdown-menu {
        background-color: #f9f9f9;
    }

    .navbar-custom .navbar-nav .dropdown-menu .dropdown-item:hover {
        background-color: #ddd;
    }
</style>

<body>

    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="restaurantesDropdown" role="button"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Restaurantes
                        </a>
                        <div class="dropdown-menu" aria-labelledby="restaurantesDropdown">
                            <a class="dropdown-item" href="VerRestaurantes.php">Administración de la Infomación De
                                Restaurantes</a>
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="pedidosDropdown" role="button"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Pedidos
                        </a>
                        <div class="dropdown-menu" aria-labelledby="pedidosDropdown">
                            <a class="dropdown-item" href="VerPedidos.php">Administración de la Infomación De los
                                Pedidos</a>
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="usuariosDropdown" role="button"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Atención al Cliente
                        </a>
                        <div class="dropdown-menu" aria-labelledby="usuariosDropdown">
                            <a class="dropdown-item" href="VerUsuarios.php">Administración de la Infomación De los
                                Usuarios</a>
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link " href="../Administrador.php">Regresar</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <body>
        <h2 class="display-4">Lista de Barrios</h2>
        <div class="container">
            <table class="table table-sm">
                <tr>
                    <th>Id barrio</th>
                    <th>Barrio</th>
                    <th>Id distrito</th>
                    <th>Id provincia</th>
                    <th>Id cantón</th>
                    <th>Id país</th>
                    <th>Descripción</th>
                    <th>Acciones</th>
                </tr>
                <?php if (isset($barrios) && is_array($barrios)): ?>
                    <?php foreach ($barrios as $barrio): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($barrio['p_id_barrio']); ?></td>
                            <td><?php echo htmlspecialchars($barrio['p_nombre_barrio']); ?></td>
                            <td><?php echo htmlspecialchars($barrio['p_id_distrito']); ?></td>
                            <td><?php echo htmlspecialchars($barrio['p_id_provincia']); ?></td>
                            <td><?php echo htmlspecialchars($barrio['p_id_canton']); ?></td>
                            <td><?php echo htmlspecialchars($barrio['p_id_pais']); ?></td>
                            <td><?php echo htmlspecialchars($barrio['p_descripcion']); ?></td>
                            <td>
                                <a href="../Vistas/Update/update_barrios.php?id_barrio=<?php echo urlencode($barrio['p_id_barrio']); ?>"
                                    class="btn btn-primary">Editar</a>
                                <a href="../Controlador/Delete/eliminar_barrio.php?id_barrio=<?php echo urlencode($barrio['p_id_barrio']); ?>"
                                    class="btn btn-danger"
                                    onclick="return confirm('¿Estás seguro de que deseas eliminar este barrio?\n\nID Barrio: <?php echo htmlspecialchars($barrio['p_id_barrio']); ?>\nNombre Barrio: <?php echo htmlspecialchars($barrio['p_nombre_barrio']); ?>\nID Distrito: <?php echo htmlspecialchars($barrio['p_id_distrito']); ?>\nID Provincia: <?php echo htmlspecialchars($barrio['p_id_provincia']); ?>\nID Cantón: <?php echo htmlspecialchars($barrio['p_id_canton']); ?>\nID País: <?php echo htmlspecialchars($barrio['p_id_pais']); ?>\nDescripción: <?php echo htmlspecialchars($barrio['p_descripcion']); ?>');">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <td colspan="7">
                        <a href="../Vistas/Insert/barrios.php" class="btn btn-primary">Ingresar nuevo</a>
                    </td>
                    </tr>
                <?php else: ?>
                    <tr>
                        <td colspan="7">No se encontraron áreas de cobertura.</td>
                    </tr>
                    <tr>

                    <?php endif; ?>
            </table>
            <nav aria-label="Page navigation">
                <ul class="pagination">
                    <?php if ($totalPaginas > 1): ?>
                        <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                            <li class="page-item <?php if ($i == $paginaActual)
                                echo 'active'; ?>">
                                <a class="page-link" href="?pagina=<?php echo $i; ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
        <!-- Bootstrap JS y dependencias -->
        <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    </body>

</html>