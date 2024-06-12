<?php
include_once("../Controlador/ConexionBD.php");
$miConexion = new ConexionBD();
try {
    $conexion = $miConexion->ObtenerConexion();
    $stmt = $conexion->query("SELECT * FROM obtener_provincias()");
    $provincias = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error al ejecutar: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Provincias</title>
    <link rel="stylesheet" href="../Bootstrap/css/bootstrap.min.css">
</head>

<body>
    <h2 class="display-4">Lista de Provincias</h2>
    <div class="container">
        <table class="table table-sm">
            <tr>
                <th>ID Provincia</th>
                <th>Nombre</th>
                <th>ID País</th>
                <th>Descripción</th>
            </tr>
            <?php if (isset($provincias) && is_array($provincias)) : ?>
                <?php foreach ($provincias as $provincia) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($provincia['p_id_provincia']); ?></td>
                        <td><?php echo htmlspecialchars($provincia['p_nombre_provincia']); ?></td>
                        <td><?php echo htmlspecialchars($provincia['p_id_pais']); ?></td>
                        <td><?php echo htmlspecialchars($provincia['p_descripcion']); ?></td>
                        <td>
                            <a href="../Vistas/Update/update_provincia.php?id_provincia=<?php echo urlencode($provincia['p_id_provincia']); ?>" class="btn btn-primary">Editar</a>
                            <a href="../Controlador/Delete/eliminar_provincia.php?id_provincia=<?php echo urlencode($provincia['p_id_provincia']); ?>" class="btn btn-danger" onclick="return confirm('¿Está seguro de que desea eliminar esta provincia?\n\nID Provincia: <?php echo htmlspecialchars($provincia['p_id_provincia']); ?>\nNombre: <?php echo htmlspecialchars($provincia['p_nombre_provincia']); ?>\nID País: <?php echo htmlspecialchars($provincia['p_id_pais']); ?>\nDescripción: <?php echo htmlspecialchars($provincia['p_descripcion']); ?>');">Eliminar</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <td colspan="7">
                            <a href="../Vistas/Insert/provincias.php" class="btn btn-primary">Ingresar nuevo</a>
                        </td>
                    </tr>
            <?php else : ?>
                <tr>
                    <td colspan="4">No se encontraron provincias.</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</body>

</html>