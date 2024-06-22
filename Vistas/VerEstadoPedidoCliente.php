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

</body>

</html>