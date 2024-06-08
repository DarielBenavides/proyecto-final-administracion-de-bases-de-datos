<?php
include_once("../Controlador/ConexionBD.php");
$miConexion = new ConexionBD();

try {
    $conexion = $miConexion->ObtenerConexion();


    $totalRegistrosStmt = $conexion->query("SELECT COUNT(*) FROM areas_cobertura_restaurante");
    $totalRegistros = $totalRegistrosStmt->fetchColumn();


    $registrosPorPagina = 15;

    $totalPaginas = ceil($totalRegistros / $registrosPorPagina);


    $paginaActual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;

    $offset = ($paginaActual - 1) * $registrosPorPagina;


    $stmt = $conexion->prepare("SELECT * FROM areas_cobertura_restaurante LIMIT :limit OFFSET :offset");
    $stmt->bindParam(':limit', $registrosPorPagina, PDO::PARAM_INT);
    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $areas = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error al ejecutar: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Áreas de Cobertura</title>
    <link rel="stylesheet" href="../Bootstrap/css/bootstrap.min.css">
</head>

<body>
    <h2 class="display-4">Lista de Áreas de Cobertura</h2>
    <div class="container">
        <table class="table">
            <tr>
                <th>ID Área</th>
                <th>ID Restaurante</th>
                <th>ID Provincia</th>
                <th>ID Cantón</th>
                <th>ID Distrito</th>
                <th>ID País</th>
                <th>Acciones</th>
            </tr>
            <?php if (isset($areas) && is_array($areas)) : ?>
                <?php foreach ($areas as $area) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($area['id_area_cobertura']); ?></td>
                        <td><?php echo htmlspecialchars($area['id_restaurante']); ?></td>
                        <td><?php echo htmlspecialchars($area['id_provincia']); ?></td>
                        <td><?php echo htmlspecialchars($area['id_canton']); ?></td>
                        <td><?php echo htmlspecialchars($area['id_distrito']); ?></td>
                        <td><?php echo htmlspecialchars($area['id_pais']); ?></td>
                        <td>
                            <a href="../Vistas/Insert/Insert_Area_Cobertura.php?id_area_cobertura=<?php echo urlencode($area['id_area_cobertura']); ?>" class="btn btn-primary">Insertar</a>
                        </td>
                    </tr>
                    <tr>

                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="7">No se encontraron áreas de cobertura.</td>
                </tr>
            <?php endif; ?>
        </table>
        <nav aria-label="Page navigation">
            <ul class="pagination">
                <?php if ($totalPaginas > 1) : ?>
                    <?php for ($i = 1; $i <= $totalPaginas; $i++) : ?>
                        <li class="page-item <?php if ($i == $paginaActual) echo 'active'; ?>">
                            <a class="page-link" href="?pagina=<?php echo $i; ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</body>

</html>