<?php
require '../../Controlador/ConexionBD.php';


$id_correo = isset($_GET['id_correo_electronico']) ? $_GET['id_correo_electronico'] : '';

if (!$id_correo) {
    die('Cédula no proporcionada.');
}


$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();


$query = "SELECT * FROM correo_electronico WHERE id_correo_electronico = :id_correo";
$stmt = $conexion->prepare($query);
$stmt->execute(['id_correo' => $id_correo]);
$correo_electronico = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$correo_electronico) {
    die('Correo no encontrado.');
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
    <title>Actualizar Correo Electrónico</title>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mt-5">
                <h1 class="text-center mb-4">Actualizar Correo Electrónico</h1>
                <form method="post" action="../../Controlador/Update/actualizar_correo_electronico.php">
                    <div class="mb-3">
                        <label for="id_correo_electronico" class="form-label">ID Correo Electrónico:</label>
                        <input name="id_correo_electronico" id="id_correo_electronico" class="form-control" value="<?php echo htmlspecialchars($correo_electronico['id_correo_electronico']); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="correo_electronico" class="form-label">Correo Electrónico:</label>
                        <input type="email" name="correo_electronico" id="correo_electronico" class="form-control" value="<?php echo htmlspecialchars($correo_electronico['correo_electronico']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" name="descripcion" id="descripcion" class="form-control" value="<?php echo htmlspecialchars($correo_electronico['descripcion']); ?>" required>
                    </div>
                    <input type="submit" value="Actualizar" class="btn btn-primary">
                </form>
            </div>
        </div>
    </div>
</body>

</html>