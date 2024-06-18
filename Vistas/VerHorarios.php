<?php
include_once ("../Controlador/ConexionBD.php");
$miConexion = new ConexionBD();
try {
    $conexion = $miConexion->ObtenerConexion();
    $stmt = $conexion->query("SELECT * FROM obtener_horarios()");
    $horarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error al ejecutar: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Horarios</title>
    <link rel="stylesheet" href="../Bootstrap/css/bootstrap.min.css">
</head>

<body>
    <h2 class="display-4">Lista de horarios</h2>
    <div class="container">
        <table class="table table-sm">
            <tr>
                <th>ID Horario</th>
                <th>Descripción</th>
                <th>Horario</th>
                <th>ID Restaurante</th>
                <th>Acciones</th>
            </tr>
            <?php if (isset($horarios) && is_array($horarios)): ?>
                <?php foreach ($horarios as $horario): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($horario['p_id_horario']); ?></td>
                        <td><?php echo htmlspecialchars($horario['p_descripcion']); ?></td>
                        <td><?php echo htmlspecialchars($horario['p_horario']); ?></td>
                        <td><?php echo htmlspecialchars($horario['p_id_restaurante']); ?></td>
                        <td>
                            <a href="../Vistas/Update/update_horarios.php?id_horario=<?php echo urlencode($horario['p_id_horario']); ?>"
                                class="btn btn-primary">Editar</a>
                            <a href="../Controlador/Delete/eliminar_horario.php?id_horario=<?php echo urlencode($horario['p_id_horario']); ?>"
                                class="btn btn-danger"
                                onclick="return confirm('¿Está seguro de que desea eliminar este horario?\n\nID Horario: <?php echo htmlspecialchars($horario['p_id_horario']); ?>\nDescripción: <?php echo htmlspecialchars($horario['p_descripcion']); ?>\nHorario: <?php echo htmlspecialchars($horario['p_horario']); ?>\nID Restaurante: <?php echo htmlspecialchars($horario['p_id_restaurante']); ?>');">Eliminar
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <td colspan="7">
                    <a href="../Vistas/Insert/horarios.php" class="btn btn-primary">Ingresar nuevo</a>
                </td>
                </tr>
            <?php else: ?>
                <tr>
                    <td colspan="5">No se encontraron horarios.</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</body>

</html>