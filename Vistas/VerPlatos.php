<?php
include_once ("../Controlador/ConexionBD.php");
$miConexion = new ConexionBD();
try {
    $conexion = $miConexion->ObtenerConexion();
    $stmt = $conexion->query("SELECT * FROM obtener_platos()");
    $platos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error al ejecutar: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Platos</title>
    <link rel="stylesheet" href="../Bootstrap/css/bootstrap.min.css">
</head>

<body>
    <h2 class="display-4">Lista de Platos</h2>
    <div class="container">
        <table class="table table-sm">
            <tr>
                <th>ID Plato</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Precio</th>
                <th>Comisión</th>
                <th>ID Categoría</th>
                <th>ID Restaurante</th>
                <th>Acciones</th>
            </tr>
            <?php if (isset($platos) && is_array($platos)): ?>
                <?php foreach ($platos as $plato): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($plato['p_id_plato']); ?></td>
                        <td><?php echo htmlspecialchars($plato['p_nombre']); ?></td>
                        <td><?php echo htmlspecialchars($plato['p_descripcion']); ?></td>
                        <td><?php echo htmlspecialchars($plato['p_precio']); ?></td>
                        <td><?php echo htmlspecialchars($plato['p_comision']); ?></td>
                        <td><?php echo htmlspecialchars($plato['p_id_categoria']); ?></td>
                        <td><?php echo htmlspecialchars($plato['p_id_restaurante']); ?></td>
                        <td>
                            <a href="../Vistas/Update/update_plato.php?id_plato=<?php echo urlencode($plato['p_id_plato']); ?>"
                                class="btn btn-primary">Editar</a>
                            <a href="../Controlador/Delete/eliminar_plato.php?id_plato=<?php echo urlencode($plato['p_id_plato']); ?>"
                                class="btn btn-danger"
                                onclick="return confirm('¿Está seguro de que desea eliminar este plato?\n\nID Plato: <?php echo htmlspecialchars($plato['p_id_plato']); ?>\nNombre: <?php echo htmlspecialchars($plato['p_nombre']); ?>\nDescripción: <?php echo htmlspecialchars($plato['p_descripcion']); ?>\nPrecio: <?php echo htmlspecialchars($plato['p_precio']); ?>\nComisión: <?php echo htmlspecialchars($plato['p_comision']); ?>\nID Categoría: <?php echo htmlspecialchars($plato['p_id_categoria']); ?>\nID Restaurante: <?php echo htmlspecialchars($plato['p_id_restaurante']); ?>');">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <td colspan="7">
                    <a href="../Vistas/Insert/plato.php" class="btn btn-primary">Ingresar nuevo</a>
                </td>
                </tr>
            <?php else: ?>
                <tr>
                    <td colspan="8">No se encontraron platos.</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</body>

</html>