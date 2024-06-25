<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit();
}

include_once ("../Controlador/ConexionBD.php");
$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();

$cedula = $_SESSION['usuario_id'];
$pedidos = [];

try {
    $stmtPedidos = $conexion->prepare("SELECT * FROM vista_pedidos_completa WHERE cedula_repartidor = :cedula ORDER BY id_pedido DESC");
    $stmtPedidos->bindParam(':cedula', $cedula);
    $stmtPedidos->execute();
    $pedidos = $stmtPedidos->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Bootstrap/css/bootstrap.min.css">
    <title>Gestión de Pedidos - Administrador</title>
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
</head>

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
                        <a class="nav-link dropdown-toggle" href="#" id="infoDropdown" role="button"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Mi Información
                        </a>
                        <div class="dropdown-menu" aria-labelledby="infoDropdown">
                            <a class="dropdown-item" href="datos_usuario.php">Ver Mi Información</a>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a href="../Repartidor.php" class="nav-link ">Regresar</a>
                    </li>
                    <li class="nav-item">
                        <a href="../Controlador/cerrar_sesion.php" class="nav-link ">Cerrar sesión</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                Gestión de Pedidos
            </div>
            <div class="card-body">
                <h5 class="card-title">Pedidos Asignados al Repartidor (Cédula:
                    <?php echo htmlspecialchars($cedula); ?>)
                </h5>
                <table class="table table-striped table-sm">
                    <thead>
                        <tr>
                            <th>ID Pedido</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($pedidos)): ?>
                        <?php foreach ($pedidos as $pedido): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($pedido['id_pedido']); ?></td>
                            <td><?php echo htmlspecialchars($pedido['estado_pedido_cliente']); ?></td>
                            <td>
                                <form method="post" action="../Controlador/Update/actualizar_estado.php">
                                    <input type="hidden" name="id_pedido"
                                        value="<?php echo htmlspecialchars($pedido['id_pedido']); ?>">
                                    <select name="estado" class="form-control form-control-sm">
                                        <option value="REST"
                                            <?php echo empty($pedido['estado_pedido_cliente']) == 'REST' ? 'selected' : ''; ?>>
                                            REST</option>
                                        <option value="CANCEL"
                                            <?php echo $pedido['estado_pedido_cliente'] == 'CANCEL' ? 'selected' : ''; ?>>
                                            CANCEL</option>
                                        <option value="RUTA"
                                            <?php echo $pedido['estado_pedido_cliente'] == 'RUTA' ? 'selected' : ''; ?>>
                                            RUTA</option>
                                        <option value="ENTREGADO"
                                            <?php echo $pedido['estado_pedido_cliente'] == 'ENTREGADO' ? 'selected' : ''; ?>>
                                            ENTREGADO</option>
                                        <option value="RECHAZADO"
                                            <?php echo $pedido['estado_pedido_cliente'] == 'RECHAZADO' ? 'selected' : ''; ?>>
                                            RECHAZADO</option>
                                    </select>
                                    <button type="submit" formaction="../Controlador/Update/actualizar_estado.php"
                                        formmethod="post" class="btn btn-primary">Actualizar</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <tr>
                            <td colspan="3">No se encontraron pedidos asignados.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS y dependencias -->
    <!-- Bootstrap JS y dependencias -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>

</html>