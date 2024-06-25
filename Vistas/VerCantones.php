<?php
include_once ("../Controlador/ConexionBD.php");
$miConexion = new ConexionBD();
try {
    $conexion = $miConexion->ObtenerConexion();
    $totalRegistros = $conexion->query("SELECT COUNT(*) FROM obtener_cantones()")->fetchColumn();

    $registrosPorPagina = 15;
    $totalPaginas = ceil($totalRegistros / $registrosPorPagina);
    $paginaActual = isset($_GET['pagina']) ? (int) $_GET['pagina'] : 1;
    if ($paginaActual < 1) {
        $paginaActual = 1;
    } elseif ($paginaActual > $totalPaginas) {
        $paginaActual = $totalPaginas;
    }

    $offset = ($paginaActual - 1) * $registrosPorPagina;
    $stmt = $conexion->prepare("SELECT * FROM obtener_cantones() LIMIT :limit OFFSET :offset");
    $stmt->bindParam(':limit', $registrosPorPagina, PDO::PARAM_INT);
    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $cantones = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error al ejecutar: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Cantones</title>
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
        <h2 class="display-4">Lista de Cantones</h2>
        <div class="container">
            <table class="table table-sm">
                <tr>
                    <th>Id cantón</th>
                    <th>Cantón</th>
                    <th>Id provincia</th>
                    <th>Id país</th>
                    <th>Descripción</th>
                    <th>Acciones</th>
                </tr>
                <?php if (isset($cantones) && is_array($cantones)): ?>
                    <?php foreach ($cantones as $canton): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($canton['p_id_canton']); ?></td>
                            <td><?php echo htmlspecialchars($canton['p_nombre_canton']); ?></td>
                            <td><?php echo htmlspecialchars($canton['p_id_provincia']); ?></td>
                            <td><?php echo htmlspecialchars($canton['p_id_pais']); ?></td>
                            <td><?php echo htmlspecialchars($canton['p_descripcion']); ?></td>
                            <td>
                                <a href="../Vistas/Update/update_cantones.php?id_canton=<?php echo urlencode($canton['p_id_canton']); ?>"
                                    class="btn btn-primary">Editar</a>
                                <a href="../Controlador/Delete/eliminar_cantones.php?id_canton=<?php echo urlencode($canton['p_id_canton']); ?>"
                                    class="btn btn-danger"
                                    onclick="return confirm('¿Estás seguro de que deseas eliminar este cantón?\n\nID Cantón: <?php echo htmlspecialchars($canton['p_id_canton']); ?>\nNombre Cantón: <?php echo htmlspecialchars($canton['p_nombre_canton']); ?>\nID Provincia: <?php echo htmlspecialchars($canton['p_id_provincia']); ?>\nID País: <?php echo htmlspecialchars($canton['p_id_pais']); ?>\nDescripción: <?php echo htmlspecialchars($canton['p_descripcion']); ?>');">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <td colspan="7">
                        <a href="../Vistas/Insert/cantones.php" class="btn btn-primary">Ingresar nuevo</a>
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
                    <?php
                    $paginaInicio = max(1, $paginaActual - 1);
                    $paginaFin = min($totalPaginas, $paginaActual + 1);
                    if ($paginaActual > 1) {
                        echo '<li class="page-item"><a class="page-link" href="?pagina=' . ($paginaActual - 1) . '">Anterior</a></li>';
                    }
                    for ($i = $paginaInicio; $i <= $paginaFin; $i++) {
                        echo '<li class="page-item ' . ($i == $paginaActual ? 'active' : '') . '"><a class="page-link" href="?pagina=' . $i . '">' . $i . '</a></li>';
                    }
                    if ($paginaActual < $totalPaginas) {
                        echo '<li class="page-item"><a class="page-link" href="?pagina=' . ($paginaActual + 1) . '">Siguiente</a></li>';
                    }
                    ?>
                </ul>
            </nav>
        </div>
        <!-- Bootstrap JS y dependencias -->
        <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    </body>

</html>