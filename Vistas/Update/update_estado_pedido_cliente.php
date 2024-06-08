<?php
require '../../Controlador/ConexionBD.php';
$id_pedido_cliente = isset($_GET['id_pedido_cliente']) ? $_GET['id_pedido_cliente'] : '';
if (!$id_pedido_cliente) {
    die('ID Pedido Cliente no proporcionado.');
}
$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();
$query = "SELECT * FROM estado_pedido_cliente WHERE id_pedido_cliente = :id_pedido_cliente";
$stmt = $conexion->prepare($query);
$stmt->execute(['id_pedido_cliente' => $id_pedido_cliente]);
$estado = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$estado) {
    die('Estado no encontrado.');
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
    <title>Actualizar Estado de Pedido</title>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mt-5">
                <h1 class="text-center mb-4">Actualizar Estado de Pedido</h1>
                <form method="post" action="../../Controlador/Update/actualizar_estado_pedido.php">
                    <div class="mb-3">
                        <label for="id_pedido_cliente" class="form-label">ID del Pedido Cliente:</label>
                        <input name="id_pedido_cliente" id="id_pedido_cliente" class="form-control" value="<?php echo htmlspecialchars($estado['id_pedido_cliente']); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="cedula" class="form-label">Cédula:</label>
                        <input type="text" name="cedula" id="cedula" class="form-control" value="<?php echo htmlspecialchars($estado['cedula']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_pedido" class="form-label">ID del Pedido:</label>
                        <input type="number" name="id_pedido" id="id_pedido" class="form-control" value="<?php echo htmlspecialchars($estado['id_pedido']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="estado" class="form-label">Estado:</label>
                        <input type="text" name="estado" id="estado" class="form-control" value="<?php echo htmlspecialchars($estado['estado']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" name="descripcion" id="descripcion" class="form-control" value="<?php echo htmlspecialchars($estado['descripcion']); ?>" required>
                    </div>
                    <input type="submit" value="Actualizar" class="btn btn-primary">
                </form>
            </div>
        </div>
    </div>
</body>

</html>