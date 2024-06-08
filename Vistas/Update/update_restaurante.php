<?php
require '../../Controlador/ConexionBD.php';
$id_restaurante = isset($_GET['id_restaurante']) ? $_GET['id_restaurante'] : '';
if (!$id_restaurante) {
    die('ID Restaurante no proporcionado.');
}
$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();
$query = "SELECT * FROM restaurante WHERE id_restaurante = :id_restaurante";
$stmt = $conexion->prepare($query);
$stmt->execute(['id_restaurante' => $id_restaurante]);
$restaurante = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$restaurante) {
    die('Restaurante no encontrado.');
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
    <title>Actualizar Restaurante</title>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mt-5">
                <h1 class="text-center mb-4">Actualizar Restaurante</h1>
                <form method="post" action="../../Controlador/Update/actualizar_restaurante.php">
                    <div class="mb-3">
                        <label for="id_restaurante" class="form-label">ID del Restaurante:</label>
                        <input name="id_restaurante" id="id_restaurante" class="form-control" value="<?php echo htmlspecialchars($restaurante['id_restaurante']); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre:</label>
                        <input type="text" name="nombre" id="nombre" class="form-control" value="<?php echo htmlspecialchars($restaurante['nombre']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" name="descripcion" id="descripcion" class="form-control" value="<?php echo htmlspecialchars($restaurante['descripcion']); ?>" required>
                    </div>
                    <input type="submit" value="Actualizar" class="btn btn-primary">
                </form>
            </div>
        </div>
    </div>
</body>

</html>