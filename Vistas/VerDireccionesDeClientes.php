<?php
include_once ("../Controlador/ConexionBD.php");

$cedula = isset($_GET['cedula']) ? $_GET['cedula'] : '';

$direccionClientes = [];
$miConexion = new ConexionBD();
try {
    $conexion = $miConexion->ObtenerConexion();
    $stmt = $conexion->query("SELECT * FROM obtener_direcciones_de_clientes('$cedula')");
    $direccionClientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error al ejecutar: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Direccion Clientes</title>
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
                            Atención al cliente
                        </a>
                        <div class="dropdown-menu" aria-labelledby="usuariosDropdown">
                            <a class="dropdown-item" href="VerUsuarios.php">Administración de la información del
                                usuario</a>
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
        <h2 class="display-4">Lista de direcciones de clientes</h2>
        <div class="container">
            <table class="table table-sm">
                <tr>
                    <th>Id direccion</th>
                    <th>Id provincia</th>
                    <th>Id cantón</th>
                    <th>Id distritos</th>
                    <th>Id barrio</th>
                    <th>Id pais</th>
                    <th>Cedula</th>
                </tr>
                <?php if (!empty($direccionClientes)): ?>
                    <?php foreach ($direccionClientes as $direccion): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($direccion['p_id_direccion']); ?></td>
                            <td><?php echo htmlspecialchars($direccion['p_id_provincia']); ?></td>
                            <td><?php echo htmlspecialchars($direccion['p_id_canton']); ?></td>
                            <td><?php echo htmlspecialchars($direccion['p_id_distrito']); ?></td>
                            <td><?php echo htmlspecialchars($direccion['p_id_barrio']); ?></td>
                            <td><?php echo htmlspecialchars($direccion['p_id_pais']); ?></td>
                            <td><?php echo htmlspecialchars($direccion['p_cedula']); ?></td>
                            <td>

                                <a href="../Controlador/Delete/eliminar_direccion_cliente.php?id_direccion_cliente=<?php echo urlencode($direccion['p_id_direccion']); ?>&cedula=<?php echo urlencode($direccion['p_cedula']); ?>"
                                    class="btn btn-danger"
                                    onclick="return confirm('¿Está seguro de que desea eliminar esta dirección?\n\nID Dirección: <?php echo htmlspecialchars($direccion['p_id_direccion']); ?>\nID Provincia: <?php echo htmlspecialchars($direccion['p_id_provincia']); ?>\nID Cantón: <?php echo htmlspecialchars($direccion['p_id_canton']); ?>\nID Distrito: <?php echo htmlspecialchars($direccion['p_id_distrito']); ?>\nID Barrio: <?php echo htmlspecialchars($direccion['p_id_barrio']); ?>\nID País: <?php echo htmlspecialchars($direccion['p_id_pais']); ?>\nCédula: <?php echo htmlspecialchars($direccion['p_cedula']); ?>');">Eliminar</a>

                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8">No se encontraron direcciones del Cliente.</td>
                    </tr>
                <?php endif; ?>
            </table>
            <a href="../Vistas/Insert/direccion_cliente.php" class="btn btn-primary">Agregar dirección</a>
            <a href="../Vistas/VerUsuarios.php" class="btn btn-primary">Regresar</a>
        </div>
        <!-- Bootstrap JS y dependencias -->
        <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    </body>

</html>