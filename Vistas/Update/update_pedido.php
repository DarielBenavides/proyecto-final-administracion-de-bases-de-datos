<?php
require '../../Controlador/ConexionBD.php';
$id_pedido = isset($_GET['id_pedido']) ? $_GET['id_pedido'] : '';
if (!$id_pedido) {
    die('ID Pedido no proporcionado.');
}
$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();
$query = "SELECT * FROM pedido WHERE id_pedido = :id_pedido";
$stmt = $conexion->prepare($query);
$stmt->execute(['id_pedido' => $id_pedido]);
$pedido = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$pedido) {
    die('Pedido no encontrado.');
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
    <title>Actualizar Pedido</title>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mt-5">
                <h1 class="text-center mb-4">Actualizar Pedido</h1>
                <form method="post" action="../../Controlador/Update/actualizar_pedido.php">
                    <div class="mb-3">
                        <label for="id_pedido" class="form-label">ID del Pedido:</label>
                        <input name="id_pedido" id="id_pedido" class="form-control" value="<?php echo htmlspecialchars($pedido['id_pedido']); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="fecha_pedido" class="form-label">Fecha del Pedido:</label>
                        <input type="datetime-local" name="fecha_pedido" id="fecha_pedido" class="form-control" value="<?php echo htmlspecialchars(date('Y-m-d\TH:i', strtotime($pedido['fecha_pedido']))); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="fecha_entrega" class="form-label">Fecha de Entrega:</label>
                        <input type="datetime-local" name="fecha_entrega" id="fecha_entrega" class="form-control" value="<?php echo htmlspecialchars(date('Y-m-d\TH:i', strtotime($pedido['fecha_entrega']))); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="importe_total" class="form-label">Importe Total:</label>
                        <input type="number" step="0.01" name="importe_total" id="importe_total" class="form-control" value="<?php echo htmlspecialchars($pedido['importe_total']); ?>" required>
                    </div>
                    <input type="submit" value="Actualizar" class="btn btn-primary">
                </form>
            </div>
        </div>
    </div>
</body>

</html>