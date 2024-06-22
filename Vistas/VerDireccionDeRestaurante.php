<?php
include_once ("../Controlador/ConexionBD.php");

$id_restaurante = isset($_GET['id_restaurante']) ? $_GET['id_restaurante'] : '';
$direccionRestaurante = [];
$miConexion = new ConexionBD();
try {
    $conexion = $miConexion->ObtenerConexion();
    $stmt = $conexion->query("SELECT * FROM obtener_direcciones_de_restaurantes('$id_restaurante')");
    $direccionRestaurante = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error al ejecutar: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Direccion Restaurante</title>
    <link rel="stylesheet" href="../Bootstrap/css/bootstrap.min.css">
</head>

<body>
    <h2 class="display-4">Lista de direccion del restaurante</h2>
    <div class="container">
        <table class="table table-sm">
            <tr>
                <th>Id direccion</th>
                <th>Id provincia</th>
                <th>Id cantón</th>
                <th>Id distritos</th>
                <th>Id barrio</th>
                <th>Id pais</th>
                <th>Id restaurante</th>
            </tr>
            <?php if (!empty($direccionRestaurante)): ?>
                <?php foreach ($direccionRestaurante as $direccion): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($direccion['p_id_direccion_restaurante']); ?></td>
                        <td><?php echo htmlspecialchars($direccion['p_id_provincia']); ?></td>
                        <td><?php echo htmlspecialchars($direccion['p_id_canton']); ?></td>
                        <td><?php echo htmlspecialchars($direccion['p_id_distrito']); ?></td>
                        <td><?php echo htmlspecialchars($direccion['p_id_barrio']); ?></td>
                        <td><?php echo htmlspecialchars($direccion['p_id_pais']); ?></td>
                        <td><?php echo htmlspecialchars($direccion['p_id_restaurante']); ?></td>
                        <td>
                            <a href="../Vistas/VerRestaurantes.php" class="btn btn-primary">Regresar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>

            <?php else: ?>
                <tr>
                    <td colspan="8">No se encontraron direcciones del restaurante.</td>
                </tr>
                <tr>
                    <td colspan="8">
                        <a href="../Vistas/VerRestaurantes.php" class="btn btn-primary">Regresar</a>
                        <a href="../Vistas/Insert/direccion_restaurante.php" class="btn btn-primary">Agregar dirección</a>
                        <a href="../Controlador/Delete/eliminar_direccion_restaurante.php?id_direccion_restaurante=<?php echo urlencode($direccion['p_id_direccion_restaurante']); ?>"
                            class="btn btn-danger"
                            onclick="return confirm('¿Está seguro de que desea eliminar esta dirección de cliente con los siguientes detalles?\n\nID Dirección: <?php echo htmlspecialchars($direccion['p_id_direccion_restaurante']); ?>\nProvincia: <?php echo htmlspecialchars($direccion['p_id_provincia']); ?>\nCantón: <?php echo htmlspecialchars($direccion['p_id_canton']); ?>\nDistrito: <?php echo htmlspecialchars($direccion['p_id_distrito']); ?>\nBarrio: <?php echo htmlspecialchars($direccion['p_id_barrio']); ?>\nPaís: <?php echo htmlspecialchars($direccion['p_id_pais']); ?>');">Eliminar</a>
                    </td>

                <?php endif; ?>
        </table>
    </div>