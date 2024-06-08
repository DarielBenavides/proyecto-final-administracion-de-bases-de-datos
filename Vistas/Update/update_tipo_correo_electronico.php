<?php
require '../../Controlador/ConexionBD.php';
$id_tipo = isset($_GET['id_tipo']) ? $_GET['id_tipo'] : '';
if (!$id_tipo) {
    die('ID Tipo no proporcionado.');
}
$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();
$query = "SELECT * FROM tipos_correo_electronico WHERE id_tipos = :id_tipo";
$stmt = $conexion->prepare($query);
$stmt->execute(['id_tipo' => $id_tipo]);
$tipo_correo = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$tipo_correo) {
    die('Tipo de correo electrónico no encontrado.');
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
    <title>Actualizar Tipo de Correo Electrónico</title>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mt-5">
                <h1 class="text-center mb-4">Actualizar Tipo de Correo Electrónico</h1>
                <form method="post" action="../../Controlador/Update/actualizar_tipo_correo.php">
                    <div class="mb-3">
                        <label for="id_tipo" class="form-label">ID del Tipo:</label>
                        <input name="id_tipo" id="id_tipo" class="form-control" value="<?php echo htmlspecialchars($tipo_correo['id_tipos']); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="tipo" class="form-label">Tipo:</label>
                        <input type="text" name="tipo" id="tipo" class="form-control" value="<?php echo htmlspecialchars($tipo_correo['tipo']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" name="descripcion" id="descripcion" class="form-control" value="<?php echo htmlspecialchars($tipo_correo['descripcion']); ?>" required>
                    </div>
                    <input type="submit" value="Actualizar" class="btn btn-primary">
                </form>
            </div>
        </div>
    </div>
</body>

</html>