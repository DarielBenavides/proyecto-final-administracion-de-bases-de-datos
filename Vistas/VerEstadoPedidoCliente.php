<?php
include_once ("../Controlador/ConexionBD.php");
$miConexion = new ConexionBD();
try {
    $conexion = $miConexion->ObtenerConexion();
    $stmt = $conexion->query("SELECT * FROM obtener_estados_de_los_pedidos()");
    $estados_pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error al ejecutar: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Estados de los Pedidos</title>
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
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link " href="../Administrador.php">Regresar</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <body>
        <h2 class="display-4">Lista de estados de los pedidos</h2>
        <div class="container">
            <table class="table table-sm">
                <tr>
                    <th>ID Pedido Cliente</th>
                    <th>Cédula</th>
                    <th>ID Pedido</th>
                    <th>Estado</th>
                    <th>Descripción</th>
                    <th>Acciones</th>
                </tr>
                <?php if (isset($estados_pedidos) && is_array($estados_pedidos)): ?>
                    <?php foreach ($estados_pedidos as $estado): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($estado['p_id_pedido_cliente']); ?></td>
                            <td><?php echo htmlspecialchars($estado['p_cedula']); ?></td>
                            <td><?php echo htmlspecialchars($estado['p_id_pedido']); ?></td>
                            <td><?php echo htmlspecialchars($estado['p_estado']); ?></td>
                            <td><?php echo htmlspecialchars($estado['p_descripcion']); ?></td>
                            <td>
                                <a href="../Vistas/Update/update_estado_pedido.php?id_pedido_cliente=<?php echo urlencode($estado['p_id_pedido_cliente']); ?>"
                                    class="btn btn-primary">Editar</a>

                                <a href="../Controlador/Delete/eliminar_estado_pedido_cliente.php?id_pedido_cliente=<?php echo urlencode($estado['p_id_pedido_cliente']); ?>"
                                    class="btn btn-danger"
                                    onclick="return confirm('¿Está seguro de que desea eliminar este estado?\n\nID Pedido Cliente: <?php echo htmlspecialchars($estado['p_id_pedido_cliente']); ?>\nCédula: <?php echo htmlspecialchars($estado['p_cedula']); ?>\nID Pedido: <?php echo htmlspecialchars($estado['p_id_pedido']); ?>\nEstado: <?php echo htmlspecialchars($estado['p_estado']); ?>\nDescripción: <?php echo htmlspecialchars($estado['p_descripcion']); ?>');">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <td colspan="7">
                        <a href="../Vistas/Insert/estado_pedido_cliente.php" class="btn btn-primary">Ingresar nuevo</a>
                    </td>
                    </tr>
                <?php else: ?>
                    <tr>
                        <td colspan="6">No se encontraron estados de pedidos.</td>
                    </tr>
                <?php endif; ?>
            </table>
        </div>
        <!-- Bootstrap JS y dependencias -->
        <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    </body>

</html>