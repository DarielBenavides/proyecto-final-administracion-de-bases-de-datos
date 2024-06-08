<?php
require '../../Controlador/ConexionBD.php';
$id_distrito = isset($_GET['id_distrito']) ? $_GET['id_distrito'] : '';
if (!$id_distrito) {
    die('ID de distrito no proporcionado.');
}
$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();
$query = "SELECT * FROM distritos WHERE id_distrito = :id_distrito";
$stmt = $conexion->prepare($query);
$stmt->execute(['id_distrito' => $id_distrito]);
$distrito = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$distrito) {
    die('Distrito no encontrado.');
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
    <title>Actualizar Distrito</title>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mt-5">
                <h1 class="text-center mb-4">Actualizar Distrito</h1>
                <form method="post" action="../../Controlador/Update/actualizar_distrito.php">
                    <div class="mb-3">
                        <label for="id_distrito" class="form-label">ID del Distrito:</label>
                        <input type="text" name="id_distrito" id="id_distrito" class="form-control" value="<?php echo htmlspecialchars($distrito['id_distrito']); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="nombre_distrito" class="form-label">Nombre del Distrito:</label>
                        <input type="text" name="nombre_distrito" id="nombre_distrito" class="form-control" value="<?php echo htmlspecialchars($distrito['nombre_distrito']); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="id_canton" class="form-label">ID del Cantón:</label>
                        <input type="number" name="id_canton" id="id_canton" class="form-control" value="<?php echo htmlspecialchars($distrito['id_canton']); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="id_provincia" class="form-label">ID de la Provincia:</label>
                        <input type="number" name="id_provincia" id="id_provincia" class="form-control" value="<?php echo htmlspecialchars($distrito['id_provincia']); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="id_pais" class="form-label">ID del País:</label>
                        <input type="number" name="id_pais" id="id_pais" class="form-control" value="<?php echo htmlspecialchars($distrito['id_pais']); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" name="descripcion" id="descripcion" class="form-control" value="<?php echo htmlspecialchars($distrito['descripcion']); ?>" required>
                    </div>
                    <input type="submit" value="Actualizar" class="btn btn-primary">
                </form>
            </div>
        </div>
    </div>
</body>

</html>