<?php
require '../../Controlador/ConexionBD.php';
$id_pais = isset($_GET['id_pais']) ? $_GET['id_pais'] : '';
if (!$id_pais) {
    die('ID País no proporcionado.');
}
$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();
$query = "SELECT * FROM pais WHERE id_pais = :id_pais";
$stmt = $conexion->prepare($query);
$stmt->execute(['id_pais' => $id_pais]);
$pais = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$pais) {
    die('País no encontrado.');
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
    <title>Actualizar País</title>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mt-5">
                <h1 class="text-center mb-4">Actualizar País</h1>
                <form method="post" action="../../Controlador/Update/actualizar_pais.php">
                    <div class="mb-3">
                        <label for="id_pais" class="form-label">ID del País:</label>
                        <input name="id_pais" id="id_pais" class="form-control" value="<?php echo htmlspecialchars($pais['id_pais']); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="pais" class="form-label">País:</label>
                        <input type="text" name="pais" id="pais" class="form-control" value="<?php echo htmlspecialchars($pais['pais']); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" name="descripcion" id="descripcion" class="form-control" value="<?php echo htmlspecialchars($pais['descripcion']); ?>" required>
                    </div>
                    <input type="submit" value="Actualizar" class="btn btn-primary">
                </form>
            </div>
        </div>
    </div>
</body>

</html>