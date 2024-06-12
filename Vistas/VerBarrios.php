<?php
include_once("../Controlador/ConexionBD.php");
$miConexion = new ConexionBD();

try {
    $conexion = $miConexion->ObtenerConexion();


    $totalRegistrosStmt = $conexion->query("SELECT COUNT(*) FROM obtener_barrios()");
    $totalRegistros = $totalRegistrosStmt->fetchColumn();


    $registrosPorPagina = 15;


    $totalPaginas = ceil($totalRegistros / $registrosPorPagina);


    $paginaActual = isset($_GET['pagina']) ? (int) $_GET['pagina'] : 1;


    $offset = ($paginaActual - 1) * $registrosPorPagina;


    $stmt = $conexion->prepare("SELECT * FROM obtener_barrios() LIMIT :limit OFFSET :offset");
    $stmt->bindParam(':limit', $registrosPorPagina, PDO::PARAM_INT);
    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $barrios = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error al ejecutar: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Barrios</title>
    <link rel="stylesheet" href="../Bootstrap/css/bootstrap.min.css">
</head>

<body>
    <h2 class="display-4">Lista de Barrios</h2>
    <div class="container">
        <table class="table table-sm">
            <tr>
                <th>Id barrio</th>
                <th>Barrio</th>
                <th>Id distrito</th>
                <th>Id provincia</th>
                <th>Id cantón</th>
                <th>Id país</th>
                <th>Descripción</th>
                <th>Acciones</th>
            </tr>
            <?php if (isset($barrios) && is_array($barrios)) : ?>
                <?php foreach ($barrios as $barrio) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($barrio['p_id_barrio']); ?></td>
                        <td><?php echo htmlspecialchars($barrio['p_nombre_barrio']); ?></td>
                        <td><?php echo htmlspecialchars($barrio['p_id_distrito']); ?></td>
                        <td><?php echo htmlspecialchars($barrio['p_id_provincia']); ?></td>
                        <td><?php echo htmlspecialchars($barrio['p_id_canton']); ?></td>
                        <td><?php echo htmlspecialchars($barrio['p_id_pais']); ?></td>
                        <td><?php echo htmlspecialchars($barrio['p_descripcion']); ?></td>
                        <td>
                            <a href="../Vistas/Update/update_barrios.php?id_barrio=<?php echo urlencode($barrio['p_id_barrio']); ?>" class="btn btn-primary">Editar</a>
                            <a href="../Controlador/Delete/eliminar_barrio.php?id_barrio=<?php echo urlencode($barrio['p_id_barrio']); ?>" class="btn btn-danger" onclick="return confirm('¿Estás seguro de que deseas eliminar este barrio?\n\nID Barrio: <?php echo htmlspecialchars($barrio['p_id_barrio']); ?>\nNombre Barrio: <?php echo htmlspecialchars($barrio['p_nombre_barrio']); ?>\nID Distrito: <?php echo htmlspecialchars($barrio['p_id_distrito']); ?>\nID Provincia: <?php echo htmlspecialchars($barrio['p_id_provincia']); ?>\nID Cantón: <?php echo htmlspecialchars($barrio['p_id_canton']); ?>\nID País: <?php echo htmlspecialchars($barrio['p_id_pais']); ?>\nDescripción: <?php echo htmlspecialchars($barrio['p_descripcion']); ?>');">Eliminar</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <td colspan="7">
                            <a href="../Vistas/Insert/barrios.php" class="btn btn-primary">Ingresar nuevo</a>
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
                <?php if ($totalPaginas > 1) : ?>
                    <?php for ($i = 1; $i <= $totalPaginas; $i++) : ?>
                        <li class="page-item <?php if ($i == $paginaActual)
                                                    echo 'active'; ?>">
                            <a class="page-link" href="?pagina=<?php echo $i; ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</body>

</html>