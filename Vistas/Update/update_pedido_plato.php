<?php
require '../../Controlador/ConexionBD.php';
$id_pedido_plato = isset($_GET['id_pedido_plato']) ? $_GET['id_pedido_plato'] : '';
if (!$id_pedido_plato) {
    die('ID Pedido Plato no proporcionado.');
}
$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();
$query = "SELECT * FROM pedido_plato WHERE id_pedido_plato = :id_pedido_plato";
$stmt = $conexion->prepare($query);
$stmt->execute(['id_pedido_plato' => $id_pedido_plato]);
$pedidoPlato = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$pedidoPlato) {
    die('Pedido Plato no encontrado.');
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
    <title>Actualizar Pedido Plato</title>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mt-5">
                <h1 class="text-center mb-4">Actualizar Pedido Plato</h1>
                <form method="post" action="../../Controlador/Update/actualizar_pedido_plato.php">
                    <div class="mb-3">
                        <label for="id_pedido_plato" class="form-label">ID del Pedido Plato:</label>
                        <input name="id_pedido_plato" id="id_pedido_plato" class="form-control" value="<?php echo htmlspecialchars($pedidoPlato['id_pedido_plato']); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="id_pedido" class="form-label">ID del Pedido:</label>
                        <input type="number" name="id_pedido" id="id_pedido" class="form-control" value="<?php echo htmlspecialchars($pedidoPlato['id_pedido']); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="id_plato" class="form-label">ID del Plato:</label>
                        <input type="number" name="id_plato" id="id_plato" class="form-control" value="<?php echo htmlspecialchars($pedidoPlato['id_plato']); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="unidades" class="form-label">Unidades:</label>
                        <input type="number" name="unidades" id="unidades" class="form-control" value="<?php echo htmlspecialchars($pedidoPlato['unidades']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="precio_unidad" class="form-label">Precio por Unidad:</label>
                        <input type="number" step="0.01" name="precio_unidad" id="precio_unidad" class="form-control" value="<?php echo htmlspecialchars($pedidoPlato['precio_unidad']); ?>" required>
                    </div>
                    <input type="submit" value="Actualizar" class="btn btn-primary">
                </form>
            </div>
        </div>
    </div>
</body>

</html>