<?php
include_once ("../Controlador/ConexionBD.php");
$miConexion = new ConexionBD();
try {
    $conexion = $miConexion->ObtenerConexion();
    $stmt = $conexion->query("SELECT * FROM obtener_tipos_telefonos()");
    $tipos_telefono = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error al ejecutar: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Tipos de Teléfonos</title>
    <link rel="stylesheet" href="../Bootstrap/css/bootstrap.min.css">
</head>

<body>
    <h2 class="display-4">Lista de Tipos de Teléfonos</h2>
    <div class="container">
        <table class="table table-sm">
            <tr>
                <th>ID Tipo de Teléfono</th>
                <th>Tipo de Teléfono</th>
                <th>Descripción</th>
            </tr>
            <?php if (isset($tipos_telefono) && is_array($tipos_telefono)): ?>
                <?php foreach ($tipos_telefono as $tipo_telefono): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($tipo_telefono['p_id_tipo_telefono']); ?></td>
                        <td><?php echo htmlspecialchars($tipo_telefono['p_tipo']); ?></td>
                        <td><?php echo htmlspecialchars($tipo_telefono['p_descripcion']); ?></td>
                        <td>
                            
                            <a href="../Vistas/Update/update_tipos_telefono.php?id_tipo_telefono=<?php echo urlencode($tipo_telefono['p_id_tipo_telefono']); ?>"
                                class="btn btn-primary">Editar</a>
                            <a href="../Controlador/Delete/eliminar_tipo_telefono.php?id_tipo_telefono=<?php echo urlencode($tipo_telefono['p_id_tipo_telefono']); ?>"
                                class="btn btn-danger"
                                onclick="return confirm('¿Está seguro de que desea eliminar este tipo de teléfono?\n\nID Tipo: <?php echo htmlspecialchars($tipo_telefono['p_id_tipo_telefono']); ?>\nTipo: <?php echo htmlspecialchars(addslashes($tipo_telefono['p_tipo'])); ?>\nDescripción: <?php echo htmlspecialchars(addslashes($tipo_telefono['p_descripcion'])); ?>');">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <td colspan="7">
                    <a href="../Vistas/Insert/tipos_telefono.php" class="btn btn-primary">Ingresar nuevo</a>
                </td>
                </tr>
            <?php else: ?>
                <tr>
                    <td colspan="3">No se encontraron tipos de teléfonos.</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</body>

</html>