<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit();
}

include_once ("../Controlador/ConexionBD.php");
$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_pedido'], $_POST['cedula_repartidor'], $_POST['csrf_token'])) {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die('CSRF token mismatch');
    }

    $id_pedido = $_POST['id_pedido'];
    $cedula_repartidor = $_POST['cedula_repartidor'];

    if ($cedula_repartidor !== "") { 
        try {
            $stmtExisteAsignacion = $conexion->prepare("SELECT id_pedido FROM pedido_repartidor WHERE id_pedido = :id_pedido");
            $stmtExisteAsignacion->bindParam(':id_pedido', $id_pedido, PDO::PARAM_INT);
            $stmtExisteAsignacion->execute();
            $existeAsignacion = $stmtExisteAsignacion->fetchColumn();

            if ($existeAsignacion) {
                $stmtActualizarAsignacion = $conexion->prepare("UPDATE pedido_repartidor SET cedula = :cedula_repartidor WHERE id_pedido = :id_pedido");
                $stmtActualizarAsignacion->bindParam(':cedula_repartidor', $cedula_repartidor, PDO::PARAM_STR);
                $stmtActualizarAsignacion->bindParam(':id_pedido', $id_pedido, PDO::PARAM_INT);
                $stmtActualizarAsignacion->execute();
            } else {
                $stmtInsertarAsignacion = $conexion->prepare("INSERT INTO pedido_repartidor (id_pedido, cedula) VALUES (:id_pedido, :cedula_repartidor)");
                $stmtInsertarAsignacion->bindParam(':id_pedido', $id_pedido, PDO::PARAM_INT);
                $stmtInsertarAsignacion->bindParam(':cedula_repartidor', $cedula_repartidor, PDO::PARAM_STR);
                $stmtInsertarAsignacion->execute();
            }

            $_SESSION['message'] = "Repartidor asignado correctamente.";
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit();
        } catch (PDOException $e) {
            $_SESSION['error'] = "Error al asignar repartidor: " . $e->getMessage();
        }
    } else {
        $_SESSION['error'] = "Por favor, seleccione un repartidor.";
    }
}

// Generar token CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$pedidos = [];
try {
    $stmtPedidos = $conexion->prepare("SELECT * FROM vista_pedidos_completa");
    $stmtPedidos->execute();
    $pedidos = $stmtPedidos->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

$repartidores = [];
try {
    $stmtRepartidores = $conexion->prepare("SELECT cedula, nombre_1, apellido_1 FROM usuario WHERE id_rol = 2");
    $stmtRepartidores->execute();
    $repartidores = $stmtRepartidores->fetchAll(PDO::FETCH_ASSOC);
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
    <title>Gestión de Pedidos - Administrador Distribuidor</title>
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
                            <a class="dropdown-item" href="#">Editar Mi Información</a>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container mt-5">
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-success">
                <?php echo $_SESSION['message']; unset($_SESSION['message']); ?>
            </div>
        <?php endif; ?>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger">
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                Gestión de Pedidos - Distribuidor
            </div>
            <div class="card-body">
                <h5 class="card-title">Todos los Pedidos de los Clientes</h5>
                <table class="table table-striped table-sm">
                    <thead>
                        <tr>
                            <th>ID Pedido</th>
                            <th>Fecha del Pedido</th>
                            <th>Fecha de Entrega</th>
                            <th>Importe Total</th>
                            <th>Repartidor Asignado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        
                        <?php if (!empty($pedidos)): ?>
                            <?php foreach ($pedidos as $pedido): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($pedido['id_pedido']); ?></td>
                                    <td><?php echo htmlspecialchars($pedido['fecha_pedido']); ?></td>
                                    <td><?php echo htmlspecialchars($pedido['fecha_entrega']); ?></td>
                                    <td><?php echo htmlspecialchars($pedido['importe_total']); ?></td>
                                    <td>
                                        <?php if (!empty($pedido['cedula_repartidor'])): ?>
                                            <?php echo htmlspecialchars($pedido['nombre_repartidor_1'] . ' ' . $pedido['apellido_repartidor_1']); ?>
                                        <?php else: ?>
                                            No asignado
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
                                            <input type="hidden" name="id_pedido" value="<?php echo htmlspecialchars($pedido['id_pedido']); ?>">
                                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                            <label for="repartidor_<?php echo htmlspecialchars($pedido['id_pedido']); ?>">Seleccionar Repartidor:</label>
                                            <select class="form-control" id="repartidor_<?php echo htmlspecialchars($pedido['id_pedido']); ?>" name="cedula_repartidor">
                                                <option value="">Seleccionar...</option>
                                                <?php foreach ($repartidores as $repartidor): ?>
                                                    <option value="<?php echo htmlspecialchars($repartidor['cedula']); ?>"
                                                        <?php echo ($pedido['cedula_repartidor'] === $repartidor['cedula']) ? 'selected' : ''; ?>>
                                                        <?php echo htmlspecialchars($repartidor['nombre_1'] . ' ' . $repartidor['apellido_1']); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <button type="submit" class="btn btn-primary mt-2">Asignar Repartidor</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6">No se encontraron pedidos.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS y dependencias -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="../Bootstrap/js/bootstrap.min.js"></script>
</body>

</html>

