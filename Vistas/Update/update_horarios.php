<?php
require '../../Controlador/ConexionBD.php';
$id_horario = isset($_GET['id_horario']) ? $_GET['id_horario'] : '';
if (!$id_horario) {
    die('ID Horario no proporcionado.');
}
$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();
$query = "SELECT * FROM horarios WHERE id_horario = :id_horario";
$stmt = $conexion->prepare($query);
$stmt->execute(['id_horario' => $id_horario]);
$horario = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$horario) {
    die('Horario no encontrado.');
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
    <title>Actualizar Horario</title>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mt-5">
                <h1 class="text-center mb-4">Actualizar Horario</h1>
                <form method="post" action="../../Controlador/Update/actualizar_horario.php">
                    <div class="mb-3">
                        <label for="id_horario" class="form-label">ID del Horario:</label>
                        <input name="id_horario" id="id_horario" class="form-control" value="<?php echo htmlspecialchars($horario['id_horario']); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" name="descripcion" id="descripcion" class="form-control" value="<?php echo htmlspecialchars($horario['descripcion']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="horario" class="form-label">Horario:</label>
                        <input type="text" name="horario" id="horario" class="form-control" value="<?php echo htmlspecialchars($horario['horario']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_restaurante" class="form-label">ID del Restaurante:</label>
                        <input type="number" name="id_restaurante" id="id_restaurante" class="form-control" value="<?php echo htmlspecialchars($horario['id_restaurante']); ?>" readonly>
                    </div>
                    <input type="submit" value="Actualizar" class="btn btn-primary">
                </form>
            </div>
        </div>
    </div>
</body>

</html>