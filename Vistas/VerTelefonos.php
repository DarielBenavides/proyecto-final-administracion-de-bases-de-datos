<?php
include_once ("../Controlador/ConexionBD.php");

$cedula = isset($_GET['cedula']) ? $_GET['cedula'] : '';

$miConexion = new ConexionBD();
try {
    $conexion = $miConexion->ObtenerConexion();
    $stmt = $conexion->query("SELECT * FROM obtener_telefonos('$cedula')");
    $telefonos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error al ejecutar: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Telefonos</title>
    <link rel="stylesheet" href="../Bootstrap/css/bootstrap.min.css">
</head>

<body>
    <h2 class="display-4">Lista de Teléfonos</h2>
    <div class="container">
        <table class="table table-sm">
            <tr>
                <th>ID Teléfono</th>
                <th>Cédula</th>
                <th>Teléfono</th>
                <th>Descripción</th>
                <th>ID Tipo Teléfono</th>
            </tr>
            <?php if (isset($telefonos) && is_array($telefonos)): ?>
                <?php foreach ($telefonos as $telefono): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($telefono['p_id_telefono']); ?></td>
                        <td><?php echo htmlspecialchars($telefono['p_cedula']); ?></td>
                        <td><?php echo htmlspecialchars($telefono['p_telefono']); ?></td>
                        <td><?php echo htmlspecialchars($telefono['p_descripcion']); ?></td>
                        <td><?php echo htmlspecialchars($telefono['p_id_tipo_telefono']); ?></td>
                        <td>
                            <a href="../Vistas/Update/update_telefono.php?id_telefono=<?php echo urlencode($telefono['p_id_telefono']); ?>"
                                class="btn btn-primary">Editar</a>
                            <a href="../Controlador/Delete/eliminar_telefono.php?id_telefono=<?php echo urlencode($telefono['p_id_telefono']); ?>"
                                class="btn btn-danger"
                                onclick="return confirm('¿Está seguro de que desea eliminar este teléfono?\n\nID Teléfono: <?php echo htmlspecialchars($telefono['p_id_telefono']); ?>\nCédula: <?php echo htmlspecialchars($telefono['p_cedula']); ?>\nTeléfono: <?php echo htmlspecialchars(addslashes($telefono['p_telefono'])); ?>\nDescripción: <?php echo htmlspecialchars(addslashes($telefono['p_descripcion'])); ?>');">Eliminar</a>

                        </td>
                    </tr>
                <?php endforeach; ?>
                <td colspan="7">
                    <a href="../Vistas/Insert/telefonos.php" class="btn btn-primary">Ingresar nuevo</a>
                </td>
                </tr>
            <?php else: ?>
                <tr>
                    <td colspan="5">No se encontraron teléfonos.</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</body>

</html>