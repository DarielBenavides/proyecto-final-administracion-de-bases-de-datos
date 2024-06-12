<?php
include_once("../Controlador/ConexionBD.php");
$miConexion = new ConexionBD();
try {
    $conexion = $miConexion->ObtenerConexion();
    $totalRegistros = $conexion->query("SELECT COUNT(*) FROM obtener_cantones()")->fetchColumn();

    $registrosPorPagina = 15;
    $totalPaginas = ceil($totalRegistros / $registrosPorPagina);
    $paginaActual = isset($_GET['pagina']) ? (int) $_GET['pagina'] : 1;
    if ($paginaActual < 1) {
        $paginaActual = 1;
    } elseif ($paginaActual > $totalPaginas) {
        $paginaActual = $totalPaginas;
    }

    $offset = ($paginaActual - 1) * $registrosPorPagina;
    $stmt = $conexion->prepare("SELECT * FROM obtener_cantones() LIMIT :limit OFFSET :offset");
    $stmt->bindParam(':limit', $registrosPorPagina, PDO::PARAM_INT);
    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $cantones = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error al ejecutar: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Cantones</title>
    <link rel="stylesheet" href="../Bootstrap/css/bootstrap.min.css">
</head>

<body>
    <h2 class="display-4">Lista de Cantones</h2>
    <div class="container">
        <table class="table table-sm">
            <tr>
                <th>Id cantón</th>
                <th>Cantón</th>
                <th>Id provincia</th>
                <th>Id país</th>
                <th>Descripción</th>
                <th>Acciones</th>
            </tr>
            <?php if (isset($cantones) && is_array($cantones)) : ?>
                <?php foreach ($cantones as $canton) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($canton['p_id_canton']); ?></td>
                        <td><?php echo htmlspecialchars($canton['p_nombre_canton']); ?></td>
                        <td><?php echo htmlspecialchars($canton['p_id_provincia']); ?></td>
                        <td><?php echo htmlspecialchars($canton['p_id_pais']); ?></td>
                        <td><?php echo htmlspecialchars($canton['p_descripcion']); ?></td>
                        <td>
                            <a href="../Vistas/Update/update_cantones.php?id_canton=<?php echo urlencode($canton['p_id_canton']); ?>" class="btn btn-primary">Editar</a>
                            <a href="../Controlador/Delete/eliminar_cantones.php?id_canton=<?php echo urlencode($canton['p_id_canton']); ?>" class="btn btn-danger" onclick="return confirm('¿Estás seguro de que deseas eliminar este cantón?\n\nID Cantón: <?php echo htmlspecialchars($canton['p_id_canton']); ?>\nNombre Cantón: <?php echo htmlspecialchars($canton['p_nombre_canton']); ?>\nID Provincia: <?php echo htmlspecialchars($canton['p_id_provincia']); ?>\nID País: <?php echo htmlspecialchars($canton['p_id_pais']); ?>\nDescripción: <?php echo htmlspecialchars($canton['p_descripcion']); ?>');">Eliminar</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <td colspan="7">
                            <a href="../Vistas/Insert/cantones.php" class="btn btn-primary">Ingresar nuevo</a>
                        </td>
                    </tr>
                <?php else : ?>
                    <tr>
                        <td colspan="7">No se encontraron áreas de cobertura.</td>
                    </tr>
                    <tr>
                   
                <?php endif; ?>
        </table>
        <nav aria-label="Page navigation">
            <ul class="pagination">
                <?php
                $paginaInicio = max(1, $paginaActual - 1);
                $paginaFin = min($totalPaginas, $paginaActual + 1);
                if ($paginaActual > 1) {
                    echo '<li class="page-item"><a class="page-link" href="?pagina=' . ($paginaActual - 1) . '">Anterior</a></li>';
                }
                for ($i = $paginaInicio; $i <= $paginaFin; $i++) {
                    echo '<li class="page-item ' . ($i == $paginaActual ? 'active' : '') . '"><a class="page-link" href="?pagina=' . $i . '">' . $i . '</a></li>';
                }
                if ($paginaActual < $totalPaginas) {
                    echo '<li class="page-item"><a class="page-link" href="?pagina=' . ($paginaActual + 1) . '">Siguiente</a></li>';
                }
                ?>
            </ul>
        </nav>
    </div>
</body>

</html>