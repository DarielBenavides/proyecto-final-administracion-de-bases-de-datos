<?php
include_once("../Controlador/ConexionBD.php");
$miConexion = new ConexionBD();
try {
    $conexion = $miConexion->ObtenerConexion();
    $stmt = $conexion->query("SELECT * FROM obtener_paises()");
    $paises = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error al ejecutar: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Países</title>
    <link rel="stylesheet" href="../Bootstrap/css/bootstrap.min.css">
</head>

<body>
    <h2 class="display-4">Lista de Países</h2>
    <div class="container">
        <table class="table table-sm">
            <tr>
                <th>ID País</th>
                <th>País</th>
                <th>Descripción</th>
                <th>Acciones</th>
            </tr>
            <?php if (isset($paises) && is_array($paises)) : ?>
                <?php foreach ($paises as $pais) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($pais['p_id_pais']); ?></td>
                        <td><?php echo htmlspecialchars($pais['p_pais']); ?></td>
                        <td><?php echo htmlspecialchars($pais['p_descripcion']); ?></td>
                        <td>
                            <a href="../Vistas/Update/update_pais.php?id_pais=<?php echo urlencode($pais['p_id_pais']); ?>" class="btn btn-primary">Editar</a>
                            <a href="../Controlador/Delete/eliminar_pais.php?id_pais=<?php echo urlencode($pais['p_id_pais']); ?>" class="btn btn-danger" onclick="return confirm('¿Está seguro de que desea eliminar este país?\n\nID País: <?php echo htmlspecialchars($pais['p_id_pais']); ?>\nPaís: <?php echo htmlspecialchars($pais['p_pais']); ?>\nDescripción: <?php echo htmlspecialchars($pais['p_descripcion']); ?>');">Eliminar</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <td colspan="7">
                            <a href="../Vistas/Insert/pais.php" class="btn btn-primary">Ingresar nuevo</a>
                        </td>
                    </tr>
            <?php else : ?>
                <tr>
                    <td colspan="4">No se encontraron países.</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</body>

</html>