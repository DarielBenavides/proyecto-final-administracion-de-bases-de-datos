<?php
include_once("../Controlador/ConexionBD.php");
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
            <?php if (isset($clientes) && is_array($clientes)) : ?>
                <?php foreach ($clientes as $cliente) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($cliente['p_cedula']); ?></td>
                        <td><?php if (htmlspecialchars($cliente['p_id_rol']) == 1) : ?>
                                Cliente
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($cliente['p_nombre_1']); ?></td>
                        <td><?php echo htmlspecialchars($cliente['p_nombre_2']); ?></td>
                        <td><?php echo htmlspecialchars($cliente['p_apellido_1']); ?></td>
                        <td><?php echo htmlspecialchars($cliente['p_apellido_2']); ?></td>
                        <td>

                            <a href="../Vistas/Update/update_cliente.php?cedula=<?php echo urlencode($cliente['p_cedula']); ?>" class="btn btn-primary">Editar</a>
                            <a href="../Vistas/VerDireccionesDeClientes.php?cedula=<?php echo urlencode($cliente['p_cedula']); ?>" class="btn btn-primary">Ver direcciones de cliente</a>
                            <a href="../Vistas/VerCorreosDeCliente.php?cedula=<?php echo urlencode($cliente['p_cedula']); ?>" class="btn btn-primary">Ver correos de cliente</a>
                            <a href="../Controlador/Delete/eliminar_usuario.php?cedula=<?php echo urlencode($cliente['p_cedula']); ?>" class="btn btn-danger" onclick="return confirm('¿Está seguro de que desea eliminar el usuario con los siguientes detalles?\n\nCédula: <?php echo htmlspecialchars($cliente['p_cedula']); ?>\nNombre: <?php echo htmlspecialchars(addslashes($cliente['p_nombre_1'] . ' ' . $cliente['p_nombre_2'])); ?>\nApellido: <?php echo htmlspecialchars(addslashes($cliente['p_apellido_1'] . ' ' . $cliente['p_apellido_2'])); ?>');">Eliminar</a>
                            <a href="../Vistas/VerTelefonos.php?cedula=<?php echo urlencode($cliente['p_cedula']); ?>" class="btn btn-primary">Ver Telefonos</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <td colspan="7">
                            <a href="../Vistas/Insert/usuario.php" class="btn btn-primary">Ingresar nuevo</a>
                        </td>
                    </tr>
            <?php else : ?>
                <tr>
                    <td colspan="5">No se encontraron clientes.</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</body>

</html>