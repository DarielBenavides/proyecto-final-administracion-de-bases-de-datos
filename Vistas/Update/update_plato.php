<?php
require '../../Controlador/ConexionBD.php';
$id_plato = isset($_GET['id_plato']) ? $_GET['id_plato'] : '';
if (!$id_plato) {
    die('ID Plato no proporcionado.');
}
$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();
$query = "SELECT * FROM plato WHERE id_plato = :id_plato";
$stmt = $conexion->prepare($query);
$stmt->execute(['id_plato' => $id_plato]);
$plato = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$plato) {
    die('Plato no encontrado.');
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
    <title>Actualizar Plato</title>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mt-5">
                <h1 class="text-center mb-4">Actualizar Plato</h1>
                <form method="post" action="../../Controlador/Update/actualizar_plato.php">
                    <div class="mb-3">
                        <label for="id_plato" class="form-label">ID del Plato:</label>
                        <input name="id_plato" id="id_plato" class="form-control" value="<?php echo htmlspecialchars($plato['id_plato']); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre:</label>
                        <input type="text" name="nombre" id="nombre" class="form-control" value="<?php echo htmlspecialchars($plato['nombre']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" name="descripcion" id="descripcion" class="form-control" value="<?php echo htmlspecialchars($plato['descripcion']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="precio" class="form-label">Precio:</label>
                        <input type="number" step="0.01" name="precio" id="precio" class="form-control" value="<?php echo htmlspecialchars($plato['precio']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="comision" class="form-label">Comisión:</label>
                        <input type="number" step="0.01" name="comision" id="comision" class="form-control" value="<?php echo htmlspecialchars($plato['comision']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_categoria" class="form-label">ID Categoría:</label>
                        <input type="number" name="id_categoria" id="id_categoria" class="form-control" value="<?php echo htmlspecialchars($plato['id_categoria']); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="id_restaurante" class="form-label">ID Restaurante:</label>
                        <input type="number" name="id_restaurante" id="id_restaurante" class="form-control" value="<?php echo htmlspecialchars($plato['id_restaurante']); ?>" readonly>
                    </div>
                    <input type="submit" value="Actualizar" class="btn btn-primary">
                </form>
            </div>
        </div>
    </div>
</body>

</html>