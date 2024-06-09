<?php
include_once ("../Controlador/ConexionBD.php");
$miConexion = new ConexionBD();
try {
    $conexion = $miConexion->ObtenerConexion();


    $totalRegistros = $conexion->query("SELECT COUNT(*) FROM obtener_cantones()")->fetchColumn();

    $registrosPorPagina = 15;
    $totalPaginas = ceil($totalRegistros / $registrosPorPagina);
    $paginaActual = isset($_GET['pagina']) ? (int) $_GET['pagina'] : 1;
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
        <table class="table">
            <tr>
                <th>Id cantón</th>
                <th>Cantón</th>
                <th>Id provincia</th>
                <th>Id país</th>
                <th>Descripción</th>
                <th>Acciones</th>
            </tr>
            <?php if (isset($cantones) && is_array($cantones)): ?>
                <?php foreach ($cantones as $canton): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($canton['p_id_canton']); ?></td>
                        <td><?php echo htmlspecialchars($canton['p_nombre_canton']); ?></td>
                        <td><?php echo htmlspecialchars($canton['p_id_provincia']); ?></td>
                        <td><?php echo htmlspecialchars($canton['p_id_pais']); ?></td>
                        <td><?php echo htmlspecialchars($canton['p_descripcion']); ?></td>
                        <td>
                            <a href="../Vistas/Update/update_cantones.php?id_canton=<?php echo urlencode($canton['p_id_canton']); ?>"
                                class="btn btn-primary">Editar</a>
                            <a href="../Controlador/Delete/eliminar_cantones.php?id_canton=<?php echo urlencode($canton['p_id_canton']); ?>"
                                class="btn btn-danger"
                                onclick="return confirm('¿Estás seguro de que deseas eliminar este cantón?\n\nID Cantón: <?php echo htmlspecialchars($canton['p_id_canton']); ?>\nNombre Cantón: <?php echo htmlspecialchars($canton['p_nombre_canton']); ?>\nID Provincia: <?php echo htmlspecialchars($canton['p_id_provincia']); ?>\nID País: <?php echo htmlspecialchars($canton['p_id_pais']); ?>\nDescripción: <?php echo htmlspecialchars($canton['p_descripcion']); ?>');">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">No se encontraron cantones.</td>
                </tr>
            <?php endif; ?>
        </table>
        <nav aria-label="Page navigation">
            <ul class="pagination">
                <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                    <li class="page-item <?php if ($i == $paginaActual)
                        echo 'active'; ?>">
                        <a class="page-link" href="?pagina=<?php echo $i; ?>"><?php echo $i; ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    </div>
</body>

</html>