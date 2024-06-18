<?php
include_once ("../Controlador/ConexionBD.php");
$miConexion = new ConexionBD();
try {
    $conexion = $miConexion->ObtenerConexion();
    $stmt = $conexion->query("SELECT * FROM obtener_pedidos()");
    $pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error al ejecutar: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Pedidos</title>
    <link rel="stylesheet" href="../Bootstrap/css/bootstrap.min.css">
</head>

<body>
    <h2 class="display-4">Lista de Pedidos</h2>
    <div class="container">
        <table class="table table-sm">
            <tr>
                <th>ID Pedido</th>
                <th>Fecha de Pedido</th>
                <th>Fecha de Entrega</th>
                <th>Importe Total</th>
                <th>Acciones</th>
            </tr>
            <?php if (isset($pedidos) && is_array($pedidos)): ?>
                <?php foreach ($pedidos as $pedido): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($pedido['p_id_pedido']); ?></td>
                        <td><?php echo htmlspecialchars($pedido['p_fecha_pedido']); ?></td>
                        <td><?php echo htmlspecialchars($pedido['p_fecha_entrega']); ?></td>
                        <td><?php echo htmlspecialchars($pedido['p_importe_total']); ?></td>
                        <td>
                            <a href="../Vistas/Update/update_pedido.php?id_pedido=<?php echo urlencode($pedido['p_id_pedido']); ?>"
                                class="btn btn-primary">Editar</a>
                            <a href="../Controlador/Delete/eliminar_pedido.php?id_pedido=<?php echo urlencode($pedido['p_id_pedido']); ?>"
                                class="btn btn-danger"
                                onclick="return confirm('¿Está seguro de que desea eliminar este pedido?\n\nID Pedido: <?php echo htmlspecialchars($pedido['p_id_pedido']); ?>\nFecha de Pedido: <?php echo htmlspecialchars($pedido['p_fecha_pedido']); ?>\nFecha de Entrega: <?php echo htmlspecialchars($pedido['p_fecha_entrega']); ?>\nImporte Total: <?php echo htmlspecialchars($pedido['p_importe_total']); ?>');">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <td colspan="7">
                    <a href="../Vistas/Insert/pedido.php" class="btn btn-primary">Ingresar nuevo</a>
                </td>
                </tr>
            <?php else: ?>
                <tr>
                    <td colspan="5">No se encontraron pedidos.</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</body>

</html>