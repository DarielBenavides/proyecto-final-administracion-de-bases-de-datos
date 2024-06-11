<?php
include_once("../Controlador/ConexionBD.php");
$miConexion = new ConexionBD();

try {
    $conexion = $miConexion->ObtenerConexion();
    $stmt = $conexion->query("SELECT * FROM obtener_area_cobertura_restaurante");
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
            <?php if (!empty($areas)) : ?>
                <?php foreach ($areas as $area) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($area['id_area_cobertura']); ?></td>
                        <td><?php echo htmlspecialchars($area['id_restaurante']); ?></td>
                        <td><?php echo htmlspecialchars($area['id_provincia']); ?></td>
                        <td><?php echo htmlspecialchars($area['id_canton']); ?></td>
                        <td><?php echo htmlspecialchars($area['id_distrito']); ?></td>
                        <td><?php echo htmlspecialchars($area['id_pais']); ?></td>
                        <td>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="7"><a href="../Vistas/Insert/Insert_Area_Cobertura.php" class="btn btn-primary">Ingresar nuevo</a></td>
                </tr>
            <?php else : ?>
                <tr>
                    <td colspan="7">No se encontraron áreas de cobertura.</td>
                </tr>
                <tr>
                    <td colspan="7"><a href="../Vistas/Insert/Insert_Area_Cobertura.php" class="btn btn-primary">Ingresar nuevo</a></td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</body>

</html>