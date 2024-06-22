<?php
include_once("../Controlador/ConexionBD.php");
$miConexion = new ConexionBD();
try {
    $conexion = $miConexion->ObtenerConexion();
    $stmt = $conexion->query("SELECT * FROM obtener_tipos_correos_electronicos()");
    $tipos_correos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error al ejecutar: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Tipos de Correos Electrónicos</title>
    <link rel="stylesheet" href="../Bootstrap/css/bootstrap.min.css">
</head>

<body>
    <h2 class="display-4">Lista de Tipos de Correos Electrónicos</h2>
    <div class="container">
        <table class="table table-sm">
            <tr>
                <th>ID Tipo</th>
                <th>Tipo</th>
                <th>Descripción</th>
            </tr>
            <?php if (isset($tipos_correos) && is_array($tipos_correos)) : ?>
                <?php foreach ($tipos_correos as $tipo_correo) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($tipo_correo['p_id_tipos']); ?></td>
                        <td><?php echo htmlspecialchars($tipo_correo['p_tipo']); ?></td>
                        <td><?php echo htmlspecialchars($tipo_correo['p_descripcion']); ?></td>
                        <td>
                            <a href="../Vistas/Update/update_tipo_correo_electronico.php?id_tipo=<?php echo urlencode($tipo_correo['p_id_tipos']); ?>" class="btn btn-primary">Editar</a>
                            <a href="../Controlador/Delete/eliminar_tipos_correo_electronico.php?id_tipo=<?php echo urlencode($tipo_correo['p_id_tipos']); ?>" class="btn btn-danger" onclick="return confirm('¿Está seguro de que desea eliminar este tipo de correo electrónico?\n\nID Tipo: <?php echo htmlspecialchars($tipo_correo['p_id_tipos']); ?>\nTipo: <?php echo htmlspecialchars(addslashes($tipo_correo['p_tipo'])); ?>\nDescripción: <?php echo htmlspecialchars(addslashes($tipo_correo['p_descripcion'])); ?>');">Eliminar</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <td colspan="7">
                            <a href="../Vistas/Insert/tipos_correo_electronico.php" class="btn btn-primary">Ingresar nuevo</a>
                        </td>
                    </tr>
            <?php else : ?>
                <tr>
                    <td colspan="3">No se encontraron tipos de correos electrónicos.</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</body>

</html>