<?php
include_once("../Controlador/ConexionBD.php");
$miConexion = new ConexionBD();
try {
    $conexion = $miConexion->ObtenerConexion();
    $stmt = $conexion->query("SELECT * FROM obtener_categoria()");
    $categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error al ejecutar: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Categorias</title>
    <link rel="stylesheet" href="../Bootstrap/css/bootstrap.min.css">
</head>

<body>
    <h2 class="display-4">Lista de Categorias</h2>
    <div class="container">
        <table class="table table-sm">
            <tr>
                <th>Id Categoria</th>
                <th>Categoria</th>
                <th>Descripción</th>
            </tr>
            <?php if (isset($categorias) && is_array($categorias)) : ?>
                <?php foreach ($categorias as $categoria) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($categoria['p_id_categoria']); ?></td>
                        <td><?php echo htmlspecialchars($categoria['p_categoria']); ?></td>
                        <td><?php echo htmlspecialchars($categoria['p_descripcion']); ?></td>
                        <td>
                            <a href="../Vistas/Update/update_categoria.php?id_categoria=<?php echo urlencode($categoria['p_id_categoria']); ?>" class="btn btn-primary">Editar</a>
                            <a href="../Controlador/Delete/eliminar_categoria.php?id_categoria=<?php echo urlencode($categoria['p_id_categoria']); ?>" class="btn btn-danger" onclick="return confirm('¿Está seguro de que desea eliminar esta categoría?\n\nID Categoría: <?php echo htmlspecialchars($categoria['p_id_categoria']); ?>\nCategoría: <?php echo htmlspecialchars($categoria['p_categoria']); ?>\nDescripción: <?php echo htmlspecialchars($categoria['p_descripcion']); ?>');">Eliminar</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <td colspan="7">
                            <a href="../Vistas/Insert/categoria.php" class="btn btn-primary">Ingresar nuevo</a>
                        </td>
                    </tr>
                <?php else : ?>
                    <tr>
                        <td colspan="7">No se encontraron áreas de cobertura.</td>
                    </tr>
                    <tr>
                   
                <?php endif; ?>
        </table>
    </div>
</body>

</html>