<?php
require '../../Controlador/ConexionBD.php';
$id_tipo_telefono = isset($_GET['id_tipo_telefono']) ? $_GET['id_tipo_telefono'] : '';
if (!$id_tipo_telefono) {
    die('ID Tipo de Teléfono no proporcionado.');
}
$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();
$query = "SELECT * FROM tipos_telefono WHERE id_tipo_telefono = :id_tipo_telefono";
$stmt = $conexion->prepare($query);
$stmt->execute(['id_tipo_telefono' => $id_tipo_telefono]);
$tipo_telefono = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$tipo_telefono) {
    die('Tipo de teléfono no encontrado.');
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
    <title>Actualizar Tipo de Teléfono</title>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mt-5">
                <h1 class="text-center mb-4">Actualizar Tipo de Teléfono</h1>
                <form method="post" action="../../Controlador/Update/actualizar_tipo_telefono.php">
                    <div class="mb-3">
                        <label for="id_tipo_telefono" class="form-label">ID del Tipo de Teléfono:</label>
                        <input name="id_tipo_telefono" id="id_tipo_telefono" class="form-control" value="<?php echo htmlspecialchars($tipo_telefono['id_tipo_telefono']); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="tipo" class="form-label">Tipo de Teléfono:</label>
                        <input type="text" name="tipo" id="tipo" class="form-control" value="<?php echo htmlspecialchars($tipo_telefono['tipo']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" name="descripcion" id="descripcion" class="form-control" value="<?php echo htmlspecialchars($tipo_telefono['descripcion']); ?>" required>
                    </div>
                    <input type="submit" value="Actualizar" class="btn btn-primary">
                </form>
            </div>
        </div>
    </div>
</body>

</html>