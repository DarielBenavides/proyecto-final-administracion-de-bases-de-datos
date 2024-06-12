<?php
include_once("../Controlador/ConexionBD.php");
$miConexion = new ConexionBD();
try {
    $conexion = $miConexion->ObtenerConexion();
    $totalRegistros = $conexion->query("SELECT COUNT(*) FROM obtener_distritos()")->fetchColumn();

    $registrosPorPagina = 15;
    $totalPaginas = ceil($totalRegistros / $registrosPorPagina);
    $paginaActual = isset($_GET['pagina']) ? (int) $_GET['pagina'] : 1;
    if ($paginaActual < 1) {
        $paginaActual = 1;
    } elseif ($paginaActual > $totalPaginas) {
        $paginaActual = $totalPaginas;
    }
    $offset = ($paginaActual - 1) * $registrosPorPagina;

    $stmt = $conexion->prepare("SELECT * FROM obtener_distritos() LIMIT :limit OFFSET :offset");
    $stmt->bindParam(':limit', $registrosPorPagina, PDO::PARAM_INT);
    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $distritos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error al ejecutar: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Distritos</title>
    <link rel="stylesheet" href="../Bootstrap/css/bootstrap.min.css">
</head>

<body>
    <h2 class="display-4">Lista de distritos</h2>
    <div class="container">
        <table class="table table-sm">
            <tr>
                <th>ID Distrito</th>
                <th>Nombre Distrito</th>
                <th>ID Cantón</th>
                <th>ID Provincia</th>
                <th>ID País</th>
                <th>Descripción</th>
                <th>Acciones</th>
            </tr>
            <?php if (isset($distritos) && is_array($distritos)) : ?>
                <?php foreach ($distritos as $distrito) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($distrito['p_id_distrito']); ?></td>
                        <td><?php echo htmlspecialchars($distrito['p_nombre_distrito']); ?></td>
                        <td><?php echo htmlspecialchars($distrito['p_id_canton']); ?></td>
                        <td><?php echo htmlspecialchars($distrito['p_id_provincia']); ?></td>
                        <td><?php echo htmlspecialchars($distrito['p_id_pais']); ?></td>
                        <td><?php echo htmlspecialchars($distrito['p_descripcion']); ?></td>
                        <td>
                            <a href="../Vistas/Update/update_distritos.php?id_distrito=<?php echo urlencode($distrito['p_id_distrito']); ?>" class="btn btn-primary">Editar</a>
                            <a href="../Controlador/Delete/eliminar_distritos.php?id_distrito=<?php echo urlencode($distrito['p_id_distrito']); ?>" class="btn btn-danger" onclick="return confirm('¿Está seguro de que desea eliminar este distrito?\n\nID Distrito: <?php echo htmlspecialchars($distrito['p_id_distrito']); ?>\nNombre Distrito: <?php echo htmlspecialchars($distrito['p_nombre_distrito']); ?>\nID Cantón: <?php echo htmlspecialchars($distrito['p_id_canton']); ?>\nID Provincia: <?php echo htmlspecialchars($distrito['p_id_provincia']); ?>\nID País: <?php echo htmlspecialchars($distrito['p_id_pais']); ?>\nDescripción: <?php echo htmlspecialchars($distrito['p_descripcion']); ?>');">Eliminar</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <td colspan="7">
                            <a href="../Vistas/Insert/distritos.php" class="btn btn-primary">Ingresar nuevo</a>
                        </td>
                    </tr>
            <?php else : ?>
                <tr>
                    <td colspan="7">No se encontraron distritos.</td>
                </tr>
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