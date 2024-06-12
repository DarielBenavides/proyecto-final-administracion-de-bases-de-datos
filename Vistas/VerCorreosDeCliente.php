<?php
include_once("../Controlador/ConexionBD.php");

$cedula = isset($_GET['cedula']) ? $_GET['cedula'] : '';
$correoClientes = [];
$miConexion = new ConexionBD();
try {
    $conexion = $miConexion->ObtenerConexion();
    $stmt = $conexion->query("SELECT * FROM obtener_correos_electronicos('$cedula')");
    $correoClientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error al ejecutar: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Correo de Cliente</title>
    <link rel="stylesheet" href="../Bootstrap/css/bootstrap.min.css">
</head>

<body>
    <h2 class="display-4">Correos de cliente</h2>
    <div class="container">
        <table class="table table-sm">
            <tr>
                <th>Id Correo</th>
                <th>cedula</th>
                <th>Correo electronico</th>
                <th>Tipo de Correo</th>
                <th>Descripción</th>
            </tr>
            <?php if (!empty($correoClientes)) : ?>
                <?php foreach ($correoClientes as $correo) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($correo['p_id_correo_electronico']); ?></td>
                        <td><?php echo htmlspecialchars($correo['p_cedula']); ?></td>
                        <td><?php echo htmlspecialchars($correo['p_correo_electronico']); ?></td>
                        <td><?php echo htmlspecialchars($correo['p_id_tipo_correo']); ?></td>
                        <td><?php echo htmlspecialchars($correo['p_descripcion']); ?></td>
                        <td>
                            <a href="../Vistas/Update/update_correo_electronico.php?id_correo_electronico=<?php echo urlencode($correo['p_id_correo_electronico']); ?>" class="btn btn-primary">Editar</a>
                            <a href="../Controlador/Delete/eliminar_correo_electronico.php?id_correo_electronico=<?php echo urlencode($cliente['p_id_correo_electronico']); ?>" class="btn btn-danger" onclick="return confirm('¿Está seguro de que desea eliminar este correo electrónico?\n\nID Correo: <?php echo htmlspecialchars($correo['p_id_correo_electronico']); ?>\nCédula: <?php echo htmlspecialchars($correo['p_cedula']); ?>\nCorreo Electrónico: <?php echo htmlspecialchars(addslashes($correo['p_correo_electronico'])); ?>\nDescripción: <?php echo htmlspecialchars(addslashes($correo['p_descripcion'])); ?>');">Eliminar</a>
                            <a href="../Vistas/VerUsuarios.php" class="btn btn-primary">Regresar</a>
                            <a href="agregarlaruta.a" class="btn btn-primary">Agregar nuevo correo</a> <a href="../Vistas/VerUsuarios.php" class="btn btn-primary">Regresar</a>
                            <a href="agregarlaruta.a" class="btn btn-primary">Agregar nuevo correo</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                
            <?php else : ?>
                <tr>
                <td colspan="5">No se encontraron direcciones del cliente.
                    
                </tr>
            </td>
                    <td colspan="5">
                    <a href="../Vistas/VerUsuarios.php" class="btn btn-primary"> Regresar</a>
                    <a href="../Vistas/Insert/correo_electronico.php" class="btn btn-primary">Agregar correo</a>
                    </td>
                    
            <?php endif; ?>
        </table>
    </div>
</body>

</html>