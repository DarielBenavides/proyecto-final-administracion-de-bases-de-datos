<?php
include_once ("../Controlador/ConexionBD.php");
$miConexion = new ConexionBD();
try {
    $conexion = $miConexion->ObtenerConexion();
    $stmt = $conexion->query("SELECT * FROM obtener_usuarios()");
    $clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error al ejecutar: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Clientes</title>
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
                            Atención al Ciente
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
        <h2 class="display-4">Lista de Usuarios</h2>
        <div class="container">
            <table class="table table-sm">
                <tr>
                    <th>Cédula</th>
                    <th>Rol</th>
                    <th>Primer Nombre</th>
                    <th>Segundo Nombre</th>
                    <th>Primer Apellido</th>
                    <th>Segundo Apellido</th>
                    <th>Acciones</th>
                </tr>
                <?php if (isset($clientes) && is_array($clientes)): ?>
                <?php foreach ($clientes as $cliente): ?>
                <tr>
                    <td><?php echo htmlspecialchars($cliente['p_cedula']); ?></td>
                    <td>
                        <?php 
                if (htmlspecialchars($cliente['p_id_rol']) == 1): 
                    echo "Cliente";
                elseif (htmlspecialchars($cliente['p_id_rol']) == 2): 
                    echo "Repartidor";
                elseif (htmlspecialchars($cliente['p_id_rol']) == 3): 
                    echo "Distribuidor";
                elseif (htmlspecialchars($cliente['p_id_rol']) == 4): 
                    echo "Administrador";
                endif; 
                ?>
                    </td>
                    <td><?php echo htmlspecialchars($cliente['p_nombre_1']); ?></td>
                    <td><?php echo htmlspecialchars($cliente['p_nombre_2']); ?></td>
                    <td><?php echo htmlspecialchars($cliente['p_apellido_1']); ?></td>
                    <td><?php echo htmlspecialchars($cliente['p_apellido_2']); ?></td>
                    <td>
                        <a href="../Vistas/Update/update_cliente.php?cedula=<?php echo urlencode($cliente['p_cedula']); ?>"
                            class="btn btn-primary">Editar</a>
                        <a href="../Vistas/VerDireccionesDeClientes.php?cedula=<?php echo urlencode($cliente['p_cedula']); ?>"
                            class="btn btn-primary">Ver direcciones de cliente</a>
                        <a href="../Vistas/VerCorreosDeCliente.php?cedula=<?php echo urlencode($cliente['p_cedula']); ?>"
                            class="btn btn-primary">Ver correos de cliente</a>
                        <a href="../Controlador/Delete/eliminar_usuario.php?cedula=<?php echo urlencode($cliente['p_cedula']); ?>"
                            class="btn btn-danger"
                            onclick="return confirm('¿Está seguro de que desea eliminar el usuario con los siguientes detalles?\n\nCédula: <?php echo htmlspecialchars($cliente['p_cedula']); ?>\nNombre: <?php echo htmlspecialchars(addslashes($cliente['p_nombre_1'] . ' ' . $cliente['p_nombre_2'])); ?>\nApellido: <?php echo htmlspecialchars(addslashes($cliente['p_apellido_1'] . ' ' . $cliente['p_apellido_2'])); ?>');">Eliminar</a>
                        <a href="../Vistas/VerTelefonos.php?cedula=<?php echo urlencode($cliente['p_cedula']); ?>"
                            class="btn btn-primary">Ver Telefonos</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <td colspan="7">
                    <a href="../Vistas/Insert/usuario.php" class="btn btn-primary">Ingresar nuevo</a>
                </td>
                </tr>
                <?php else: ?>
                <tr>
                    <td colspan="5">No se encontraron clientes.</td>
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