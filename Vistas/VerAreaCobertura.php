<?php
include_once ("../Controlador/ConexionBD.php");
$miConexion = new ConexionBD();
$areas = [];
try {
    $conexion = $miConexion->ObtenerConexion();
    $stmt = $conexion->query("SELECT * FROM obtener_area_cobertura_restaurante()");
    $areas = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error al ejecutar: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Áreas de Cobertura</title>
    <link rel="stylesheet" href="../Bootstrap/css/bootstrap.min.css">
</head>

<body>
    <h2 class="display-4">Lista de Áreas de Cobertura</h2>
    <div class="container">
        <table class="table table-sm">
            <tr>
                <th>ID Área</th>
                <th>ID Restaurante</th>
                <th>ID Provincia</th>
                <th>ID Cantón</th>
                <th>ID Distrito</th>
                <th>ID País</th>
                <th>Acciones</th>
            </tr>
            <?php if (!empty($areas)): ?>
                <?php foreach ($areas as $area): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($area['p_id_area_cobertura']); ?></td>
                        <td><?php echo htmlspecialchars($area['p_id_restaurante']); ?></td>
                        <td><?php echo htmlspecialchars($area['p_id_provincia']); ?></td>
                        <td><?php echo htmlspecialchars($area['p_id_canton']); ?></td>
                        <td><?php echo htmlspecialchars($area['p_id_distrito']); ?></td>
                        <td><?php echo htmlspecialchars($area['p_id_pais']); ?></td>
                        <td>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <td colspan="7">
                    <a href="../Vistas/Insert/area_cobertura_restaurante.php" class="btn btn-primary">Ingresar nuevo</a>
                    <a href="../Controlador/Delete/eliminar_area_cobertura.php?id_area_cobertura=<?php echo urlencode($area['id_area_cobertura']); ?>"
                        class="btn btn-danger"
                        onclick="return confirm('¿Estás seguro de que deseas eliminar esta área de cobertura?\n\nID Área: <?php echo htmlspecialchars($area['id_area_cobertura']); ?>\nID Restaurante: <?php echo htmlspecialchars($area['id_restaurante']); ?>\nID Provincia: <?php echo htmlspecialchars($area['id_provincia']); ?>\nID Cantón: <?php echo htmlspecialchars($area['id_canton']); ?>\nID Distrito: <?php echo htmlspecialchars($area['id_distrito']); ?>\nID País: <?php echo htmlspecialchars($area['id_pais']); ?>');">Eliminar</a>
                </td>
                </tr>
            <?php else: ?>
                <tr>
                    <td colspan="7">No se encontraron áreas de cobertura.</td>
                </tr>
                <tr>

                <?php endif; ?>
        </table>
    </div>
</body>

</html>