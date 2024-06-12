<?php
include_once("../Controlador/ConexionBD.php");
$miConexion = new ConexionBD();
try {
    $conexion = $miConexion->ObtenerConexion();
    $stmt = $conexion->query("SELECT * FROM obtener_cupones()");
    $cupones = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error al ejecutar: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Cupones</title>
    <link rel="stylesheet" href="../Bootstrap/css/bootstrap.min.css">
</head>

<body>
    <h2 class="display-4">Lista de cupones</h2>
    <div class="container">
        <table class="table table-sm">
            <tr>
                <th>Id cupón</th>
                <th>Fecha de caducidad</th>
                <th>Porcentaje de descuento</th>
                <th>Descripción</th>

            </tr>
            <?php if (isset($cupones) && is_array($cupones)) : ?>
                <?php foreach ($cupones as $cupon) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($cupon['p_id_cupon']); ?></td>
                        <td><?php echo htmlspecialchars($cupon['p_fecha_caducidad']); ?></td>
                        <td><?php echo htmlspecialchars($cupon['p_porcentaje_descuento']); ?></td>
                        <td><?php echo htmlspecialchars($cupon['p_descripcion']); ?></td>

                        <td>
                            <a href="../Vistas/Update/update_cupon.php?id_cupon=<?php echo urlencode($cupon['p_id_cupon']); ?>" class="btn btn-primary">Editar</a>
                            <a href="../Controlador/Delete/eliminar_cupon.php?id_cupon=<?php echo urlencode($cupon['p_id_cupon']); ?>" class="btn btn-danger" onclick="return confirm('¿Está seguro de que desea eliminar este cupón?\n\nID Cupón: <?php echo htmlspecialchars($cupon['p_id_cupon']); ?>\nFecha de Caducidad: <?php echo htmlspecialchars($cupon['p_fecha_caducidad']); ?>\nPorcentaje de Descuento: <?php echo htmlspecialchars($cupon['p_porcentaje_descuento']); ?>\nDescripción: <?php echo htmlspecialchars($cupon['p_descripcion']); ?>');">Eliminar</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <td colspan="7">
                            <a href="../Vistas/Insert/cupon.php" class="btn btn-primary">Ingresar nuevo</a>
                        </td>
                    </tr>
            <?php else : ?>
                <tr>
                    <td colspan="4">No se encontraron cupones.</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</body>

</html>