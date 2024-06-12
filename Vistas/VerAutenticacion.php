<?php
include_once("../Controlador/ConexionBD.php");
$miConexion = new ConexionBD();
try {
    $conexion = $miConexion->ObtenerConexion();
    $stmt = $conexion->query("SELECT * FROM obtener_autenticacion()");
    $autenticaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error al ejecutar: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Autenticación</title>
    <link rel="stylesheet" href="../Bootstrap/css/bootstrap.min.css">
</head>

<body>
    <h2 class="display-4">Lista de Usuarios</h2>
    <div class="container">
        <table class="table table-sm">
            <tr>
                <th>Usuario</th>
                <th>Contraseña</th>
                <th>Cedula</th>
                <th>Descripción</th>
            </tr>
            <?php if (isset($autenticaciones) && is_array($autenticaciones)) : ?>
                <?php foreach ($autenticaciones as $autenticacion) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($autenticacion['p_usuario']); ?></td>
                        <td><?php echo htmlspecialchars($autenticacion['p_contrasena']); ?></td>
                        <td><?php echo htmlspecialchars($autenticacion['p_cedula']); ?></td>
                        <td><?php echo htmlspecialchars($autenticacion['p_descripcion']); ?></td>
                        <td>
                            <a href="../Vistas/Update/update_autenticacion.php?usuario=<?php echo urlencode($autenticacion['p_usuario']); ?>" class="btn btn-primary">Editar</a>
                            <a href="../Controlador/Delete/eliminar_autenticacion.php?usuario=<?php echo urlencode($autenticacion['p_usuario']); ?>" class="btn btn-danger" onclick="return confirm('¿Está seguro de que desea eliminar esta autenticación?');">Eliminar</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <td colspan="7">
                            <a href="../Vistas/Insert/autenticacion.php" class="btn btn-primary">Ingresar nuevo</a>
                        </td>
                    </tr>
            <?php else : ?>
                <tr>
                    <td colspan="5">No se encontraron clientes.</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</body>

</html>