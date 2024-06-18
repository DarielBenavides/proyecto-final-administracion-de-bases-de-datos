<?php
include_once ("../Controlador/ConexionBD.php");
$miConexion = new ConexionBD();
try {
    $conexion = $miConexion->ObtenerConexion();
    $stmt = $conexion->query("SELECT * FROM obtener_pedido_plato()");
    $pedidoPlatos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error al ejecutar: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Pedido Platos</title>
    <link rel="stylesheet" href="../Bootstrap/css/bootstrap.min.css">
</head>

<body>
    <h2 class="display-4">Lista de Pedido Platos</h2>
    <div class="container">
        <table class="table table-sm">
            <tr>
                <th>ID Pedido Plato</th>
                <th>ID Pedido</th>
                <th>ID Plato</th>
                <th>Unidades</th>
                <th>Precio Unidad</th>
                <th>Acciones</th>
            </tr>
            <?php if (isset($pedidoPlatos) && is_array($pedidoPlatos)): ?>
                <?php foreach ($pedidoPlatos as $pedidoPlato): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($pedidoPlato['p_id_pedido_plato']); ?></td>
                        <td><?php echo htmlspecialchars($pedidoPlato['p_id_pedido']); ?></td>
                        <td><?php echo htmlspecialchars($pedidoPlato['p_id_plato']); ?></td>
                        <td><?php echo htmlspecialchars($pedidoPlato['p_unidades']); ?></td>
                        <td><?php echo htmlspecialchars($pedidoPlato['p_precio_unidad']); ?></td>
                        <td>
                            <a href="../Vistas/Update/update_pedido_plato.php?id_pedido_plato=<?php echo urlencode($pedidoPlato['p_id_pedido_plato']); ?>"
                                class="btn btn-primary">Editar</a>
                            <a href="../Controlador/Delete/eliminar_pedido_plato.php?id_pedido_plato=<?php echo urlencode($pedidoPlato['p_id_pedido_plato']); ?>"
                                class="btn btn-danger"
                                onclick="return confirm('¿Está seguro de que desea eliminar este pedido plato?\n\nID Pedido plato: <?php echo htmlspecialchars($pedidoPlato['p_id_pedido_plato']); ?>\nID Pedido: <?php echo htmlspecialchars($pedidoPlato['p_id_pedido']); ?>\nID plato: <?php echo htmlspecialchars($pedidoPlato['p_id_plato']); ?>\nUnidades: <?php echo htmlspecialchars($pedidoPlato['p_unidades']); ?>\nPrecio unitario: <?php echo htmlspecialchars($pedidoPlato['p_precio_unidad']); ?>');">
                                Eliminar
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <td colspan="7">
                    <a href="../Vistas/Insert/pedido_plato.php" class="btn btn-primary">Ingresar nuevo</a>
                </td>
                </tr>
            <?php else: ?>
                <tr>
                    <td colspan="6">No se encontraron pedido platos.</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</body>

</html>