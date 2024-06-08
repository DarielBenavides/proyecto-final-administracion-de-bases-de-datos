<?php
require '../../Controlador/ConexionBD.php';


$id_cupon = isset($_GET['id_cupon']) ? $_GET['id_cupon'] : '';

if (!$id_cupon) {
    die('Cédula no proporcionada.');
}


$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();


$query = "SELECT * FROM cupon WHERE id_cupon = :id_cupon";
$stmt = $conexion->prepare($query);
$stmt->execute(['id_cupon' => $id_cupon]);
$cupon = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$cupon) {
    die('Cupón no encontrado.');
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
    <title>Actualizar Cupón</title>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mt-5">
                <h1 class="text-center mb-4">Actualizar Cupón</h1>
                <form method="post" action="../../Controlador/Update/actualizar_cupon.php">
                    <div class="mb-3">
                        <label for="id_cupon" class="form-label">ID del Cupón:</label>
                        <input name="id_cupon" id="id_cupon" class="form-control" value="<?php echo htmlspecialchars($cupon['id_cupon']); ?>" readnoly>
                    </div>
                    <div class="mb-3">
                        <label for="fecha_caducidad" class="form-label">Fecha de Caducidad:</label>
                        <input type="date" name="fecha_caducidad" id="fecha_caducidad" class="form-control" value="<?php echo htmlspecialchars($cupon['fecha_caducidad']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="porcentaje_descuento" class="form-label">Porcentaje de Descuento:</label>
                        <input type="number" name="porcentaje_descuento" id="porcentaje_descuento" class="form-control" step="0.01" value="<?php echo htmlspecialchars($cupon['porcentaje_descuento']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" name="descripcion" id="descripcion" class="form-control" value="<?php echo htmlspecialchars($cupon['descripcion']); ?>" required>
                    </div>
                    <input type="submit" value="Actualizar" class="btn btn-primary">
                </form>
            </div>
        </div>
    </div>
</body>

</html>