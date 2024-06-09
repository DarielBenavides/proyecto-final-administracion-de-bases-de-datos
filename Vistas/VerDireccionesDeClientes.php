<?php
include_once ("../Controlador/ConexionBD.php");

$cedula = isset($_GET['cedula']) ? $_GET['cedula'] : '';

$direccionClientes = [];
$miConexion = new ConexionBD();
try {
    $conexion = $miConexion->ObtenerConexion();
    $stmt = $conexion->query("SELECT * FROM obtener_direcciones_de_clientes('$cedula')");
    $direccionClientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "el id es: $cedula";
} catch (PDOException $e) {
    echo "Error al ejecutar: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Direccion Clientes</title>
    <link rel="stylesheet" href="../Bootstrap/css/bootstrap.min.css">
</head>

<body>
    <h2 class="display-4">Lista de direcciones de clientes</h2>
    <div class="container">
        <table class="table">
            <tr>
                <th>Id direccion</th>
                <th>Id provincia</th>
                <th>Id cantón</th>
                <th>Id distritos</th>
                <th>Id barrio</th>
                <th>Id pais</th>
                <th>Cedula</th>
            </tr>
            <?php if (!empty($direccionClientes)): ?>
                <?php foreach ($direccionClientes as $direccion): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($direccion['p_id_direccion']); ?></td>
                        <td><?php echo htmlspecialchars($direccion['p_id_provincia']); ?></td>
                        <td><?php echo htmlspecialchars($direccion['p_id_canton']); ?></td>
                        <td><?php echo htmlspecialchars($direccion['p_id_distrito']); ?></td>
                        <td><?php echo htmlspecialchars($direccion['p_id_barrio']); ?></td>
                        <td><?php echo htmlspecialchars($direccion['p_id_pais']); ?></td>
                        <td><?php echo htmlspecialchars($direccion['p_cedula']); ?></td>
                        <td>
                            <a href="../Vistas/VerUsuarios.php" class="btn btn-primary">Regresar</a>
                            <a href="agregarlaruta.a" class="btn btn-primary">Agregar nueva direccion</a>
                            <a href="../Controlador/Delete/eliminar_direccion_cliente.php?id=<?php echo urlencode($direccion['p_id_direccion']); ?>&cedula=<?php echo urlencode($direccion['p_cedula']); ?>"
                                class="btn btn-danger"
                                onclick="return confirm('¿Está seguro de que desea eliminar esta dirección?\n\nID Dirección: <?php echo htmlspecialchars($direccion['p_id_direccion']); ?>\nID Provincia: <?php echo htmlspecialchars($direccion['p_id_provincia']); ?>\nID Cantón: <?php echo htmlspecialchars($direccion['p_id_canton']); ?>\nID Distrito: <?php echo htmlspecialchars($direccion['p_id_distrito']); ?>\nID Barrio: <?php echo htmlspecialchars($direccion['p_id_barrio']); ?>\nID País: <?php echo htmlspecialchars($direccion['p_id_pais']); ?>\nCédula: <?php echo htmlspecialchars($direccion['p_cedula']); ?>');">Eliminar</a>

                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8">No se encontraron direcciones del cliente.
                        <a href="../Vistas/VerUsuarios.php" class="link"> Regresar</a>
                        <a href="agregarlaruta.a" class="link">Agregar dirección</a>
                    </td>
                    <td> </td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</body>

</html>