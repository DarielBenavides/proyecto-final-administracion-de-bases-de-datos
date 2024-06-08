<?php
require '../../Controlador/ConexionBD.php';

$idArea = isset($_GET['id_area_cobertura']) ? $_GET['id_area_cobertura'] : '';

if (!$idArea) {
    die('Área de cobertura no proporcionada.');
}

$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();

$query = "SELECT * FROM area_cobertura_restaurante WHERE id_area_cobertura'= :idArea'";
$stmt = $conexion->prepare($query);
$stmt->execute(['idArea' => $idArea]);
$elArea = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$elArea) {
    die('Área de cobertura no encontrada.');
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
    <title>Actualizar Área de Cobertura</title>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mt-5">
                <h1 class="text-center mb-4">Actualizar Área de Cobertura</h1>
                <form method="post" action="../../Controlador/Update/actualizar_area_cobertura.php">
                    <div class="mb-3">
                        <label for="id_area" class="form-label">ID Área de Cobertura:</label>
                        <input type="text" name="id_area" id="id_area" class="form-control" value="<?php echo htmlspecialchars($elArea['id_area']); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="id_restaurante" class="form-label">ID Restaurante:</label>
                        <input type="number" name="id_restaurante" id="id_restaurante" class="form-control" value="<?php echo htmlspecialchars($elArea['id_restaurante']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_provincia" class="form-label">ID Provincia:</label>
                        <input type="number" name="id_provincia" id="id_provincia" class="form-control" value="<?php echo htmlspecialchars($elArea['id_provincia']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_canton" class="form-label">ID Cantón:</label>
                        <input type="number" name="id_canton" id="id_canton" class="form-control" value="<?php echo htmlspecialchars($elArea['id_canton']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_distrito" class="form-label">ID Distrito:</label>
                        <input type="number" name="id_distrito" id="id_distrito" class="form-control" value="<?php echo htmlspecialchars($elArea['id_distrito']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_pais" class="form-label">ID País:</label>
                        <input type="number" name="id_pais" id="id_pais" class="form-control" value="<?php echo htmlspecialchars($elArea['id_pais']); ?>">
                    </div>
                    <input type="submit" value="Actualizar" class="btn btn-primary">
                </form>
            </div>
        </div>
    </div>
</body>

</html>