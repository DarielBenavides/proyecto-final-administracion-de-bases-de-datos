<?php
require '../../Controlador/ConexionBD.php';
$id_pedido_cupon = isset($_GET['id_pedido_cupon']) ? $_GET['id_pedido_cupon'] : '';
if (!$id_pedido_cupon) {
    die('ID Pedido Cupón no proporcionado.');
}
$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();
$query = "SELECT * FROM pedido_cupon WHERE id_pedido_cupon = :id_pedido_cupon";
$stmt = $conexion->prepare($query);
$stmt->execute(['id_pedido_cupon' => $id_pedido_cupon]);
$pedidoCupon = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$pedidoCupon) {
    die('Pedido Cupón no encontrado.');
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
    <title>Actualizar Pedido Cupón</title>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mt-5">
                <h1 class="text-center mb-4">Actualizar Pedido Cupón</h1>
                <form method="post" action="../../Controlador/Update/actualizar_pedido_cupon.php">
                    <div class="mb-3">
                        <label for="id_pedido_cupon" class="form-label">ID del Pedido Cupón:</label>
                        <input name="id_pedido_cupon" id="id_pedido_cupon" class="form-control" value="<?php echo htmlspecialchars($pedidoCupon['id_pedido_cupon']); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="id_pedido" class="form-label">ID del Pedido:</label>
                        <input type="number" name="id_pedido" id="id_pedido" class="form-control" value="<?php echo htmlspecialchars($pedidoCupon['id_pedido']); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="id_cupon" class="form-label">ID del Cupón:</label>
                        <input type="number" name="id_cupon" id="id_cupon" class="form-control" value="<?php echo htmlspecialchars($pedidoCupon['id_cupon']); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" name="descripcion" id="descripcion" class="form-control" value="<?php echo htmlspecialchars($pedidoCupon['descripcion']); ?>" required>
                    </div>
                    <input type="submit" value="Actualizar" class="btn btn-primary">
                </form>
            </div>
        </div>
    </div>
</body>

</html>