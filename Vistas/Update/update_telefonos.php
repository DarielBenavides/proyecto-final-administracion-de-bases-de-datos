<?php
require '../../Controlador/ConexionBD.php';
$id_telefono = isset($_GET['id_telefono']) ? $_GET['id_telefono'] : '';
if (!$id_telefono) {
    die('ID Teléfono no proporcionado.');
}
$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();
$query = "SELECT * FROM telefonos WHERE id_telefono = :id_telefono";
$stmt = $conexion->prepare($query);
$stmt->execute(['id_telefono' => $id_telefono]);
$telefono = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$telefono) {
    die('Teléfono no encontrado.');
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
    <title>Actualizar Teléfono</title>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mt-5">
                <h1 class="text-center mb-4">Actualizar Teléfono</h1>
                <form method="post" action="../../Controlador/Update/actualizar_telefono.php">
                    <div class="mb-3">
                        <label for="id_telefono" class="form-label">ID del Teléfono:</label>
                        <input name="id_telefono" id="id_telefono" class="form-control" value="<?php echo htmlspecialchars($telefono['id_telefono']); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="cedula" class="form-label">Cédula:</label>
                        <input type="text" name="cedula" id="cedula" class="form-control" value="<?php echo htmlspecialchars($telefono['cedula']); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="telefono" class="form-label">Teléfono:</label>
                        <input type="text" name="telefono" id="telefono" class="form-control" value="<?php echo htmlspecialchars($telefono['telefono']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" name="descripcion" id="descripcion" class="form-control" value="<?php echo htmlspecialchars($telefono['descripcion']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_tipo_telefono" class="form-label">ID Tipo Teléfono:</label>
                        <input type="text" name="id_tipo_telefono" id="id_tipo_telefono" class="form-control" value="<?php echo htmlspecialchars($telefono['id_tipo_telefono']); ?>" readonly>
                    </div>
                    <input type="submit" value="Actualizar" class="btn btn-primary">
                </form>
            </div>
        </div>
    </div>
</body>

</html>