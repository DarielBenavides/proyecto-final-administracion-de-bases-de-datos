<?php
require '../../Controlador/ConexionBD.php';
$id_provincia = isset($_GET['id_provincia']) ? $_GET['id_provincia'] : '';
if (!$id_provincia) {
    die('ID Provincia no proporcionado.');
}
$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();
$query = "SELECT * FROM provincias WHERE id_provincia = :id_provincia";
$stmt = $conexion->prepare($query);
$stmt->execute(['id_provincia' => $id_provincia]);
$provincia = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$provincia) {
    die('Provincia no encontrada.');
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
    <title>Actualizar Provincia</title>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mt-5">
                <h1 class="text-center mb-4">Actualizar Provincia</h1>
                <form method="post" action="../../Controlador/Update/actualizar_provincia.php">
                    <div class="mb-3">
                        <label for="id_provincia" class="form-label">ID de la Provincia:</label>
                        <input name="id_provincia" id="id_provincia" class="form-control" value="<?php echo htmlspecialchars($provincia['id_provincia']); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="nombre_provincia" class="form-label">Nombre:</label>
                        <input type="text" name="nombre_provincia" id="nombre_provincia" class="form-control" value="<?php echo htmlspecialchars($provincia['nombre_provincia']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_pais" class="form-label">ID País:</label>
                        <input type="number" name="id_pais" id="id_pais" class="form-control" value="<?php echo htmlspecialchars($provincia['id_pais']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" name="descripcion" id="descripcion" class="form-control" value="<?php echo htmlspecialchars($provincia['descripcion']); ?>" required>
                    </div>
                    <input type="submit" value="Actualizar" class="btn btn-primary">
                </form>
            </div>
        </div>
    </div>
</body>

</html>

</html>