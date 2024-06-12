<?php
include_once("../Controlador/ConexionBD.php");
$miConexion = new ConexionBD();
try {
    $conexion = $miConexion->ObtenerConexion();
    $stmt = $conexion->query("SELECT * FROM obtener_restaurantes()");
    $restaurantes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error al ejecutar: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Restaurantes</title>
    <link rel="stylesheet" href="../Bootstrap/css/bootstrap.min.css">
</head>

<body>
    <h2 class="display-4">Lista de restaurantes</h2>
    <div class="container">
        <table class="table table-sm">
            <tr>
                <th>Id restaurante</th>
                <th>Nombre</th>
                <th>Descripción</th>
            </tr>
            <?php if (isset($restaurantes) && is_array($restaurantes)) : ?>
                <?php foreach ($restaurantes as $restaurante) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($restaurante['p_id_restaurante']); ?></td>
                        <td><?php echo htmlspecialchars($restaurante['p_nombre']); ?></td>
                        <td><?php echo htmlspecialchars($restaurante['p_descripcion']); ?></td>
                        <td>
                            <a href="../Vistas/Update/update_restaurante.php?id_restaurante=<?php echo urlencode($restaurante['p_id_restaurante']); ?>" class="btn btn-primary">Editar</a>
                            <a href="../Vistas/VerDireccionDeRestaurante.php?id_restaurante=<?php echo urlencode($restaurante['p_id_restaurante']); ?>" class="btn btn-primary">Ver dirección de restaurante</a>
                            <a href="../Controlador/Delete/eliminar_restaurante.php?id_restaurante=<?php echo urlencode($restaurante['p_id_restaurante']); ?>" class="btn btn-danger" onclick="return confirm('¿Está seguro de que desea eliminar el restaurante con los siguientes detalles?\n\nID: <?php echo htmlspecialchars($restaurante['p_id_restaurante']); ?>\nNombre: <?php echo htmlspecialchars(addslashes($restaurante['p_nombre'])); ?>\nDescripción: <?php echo htmlspecialchars(addslashes($restaurante['p_descripcion'])); ?>');">Eliminar</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <td colspan="7">
                            <a href="../Vistas/Insert/restaurante.php" class="btn btn-primary">Ingresar nuevo</a>
                        </td>
                    </tr>
                <?php else : ?>
                <tr>
                    <td colspan="3">No se encontraron restaurantes.</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</body>

</html>