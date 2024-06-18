<?php
include_once ("../Controlador/ConexionBD.php");
$miConexion = new ConexionBD();
try {
    $conexion = $miConexion->ObtenerConexion();
    $stmt = $conexion->query("SELECT * FROM obtener_pedido_cupon()");
    $pedidoCupones = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error al ejecutar: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Pedido Cupones</title>
    <link rel="stylesheet" href="../Bootstrap/css/bootstrap.min.css">
</head>

<body>
    <h2 class="display-4">Lista de Pedido Cupones</h2>
    <div class="container">
        <table class="table table-sm">
            <tr>
                <th>ID Pedido Cupón</th>
                <th>ID Pedido</th>
                <th>ID Cupón</th>
                <th>Descripción</th>
                <th>Acciones</th>
            </tr>
            <?php if (isset($pedidoCupones) && is_array($pedidoCupones)): ?>
                <?php foreach ($pedidoCupones as $pedidoCupon): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($pedidoCupon['p_id_pedido_cupon']); ?></td>
                        <td><?php echo htmlspecialchars($pedidoCupon['p_id_pedido']); ?></td>
                        <td><?php echo htmlspecialchars($pedidoCupon['p_id_cupon']); ?></td>
                        <td><?php echo htmlspecialchars($pedidoCupon['p_descripcion']); ?></td>
                        <td>
                            <a href="../Vistas/Update/update_pedido_cupon.php?id_pedido_cupon=<?php echo urlencode($pedidoCupon['p_id_pedido_cupon']); ?>"
                                class="btn btn-primary">Editar</a>
                            <a href="../Controlador/Delete/eliminar_pedido_cupon.php?id_pedido_cupon=<?php echo urlencode($pedidoCupon['p_id_pedido_cupon']); ?>"
                                class="btn btn-danger"
                                onclick="return confirm('¿Está seguro de que desea eliminar este pedido cupón?\n\nID Pedido Cupón: <?php echo htmlspecialchars($pedidoCupon['p_id_pedido_cupon']); ?>\nID Pedido: <?php echo htmlspecialchars($pedidoCupon['p_id_pedido']); ?>\nID Cupón: <?php echo htmlspecialchars($pedidoCupon['p_id_cupon']); ?>\nDescripción: <?php echo htmlspecialchars($pedidoCupon['p_descripcion']); ?>');">
                                Eliminar
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <td colspan="7">
                    <a href="../Vistas/Insert/pedido_cupon.php" class="btn btn-primary">Ingresar nuevo</a>
                </td>
                </tr>
            <?php else: ?>
                <tr>
                    <td colspan="5">No se encontraron pedido cupones.</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</body>

</html>