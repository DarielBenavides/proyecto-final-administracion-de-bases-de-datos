<?php
require '../../Controlador/ConexionBD.php';


$idCanton = isset($_GET['id_canton']) ? $_GET['id_canton'] : '';

if (!$idCanton) {
    die('Cantón no proporcionada.');
}


$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();


$query = "SELECT * FROM cantones WHERE id_canton = :idCanton";
$stmt = $conexion->prepare($query);
$stmt->execute(['idCanton' => $idCanton]);
$elCanton = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$elCanton) {
    die('Cantón no encontrado.');
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
    <title>Actualizar Cantón</title>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mt-5">
                <h1 class="text-center mb-4">Actualizar Cantón</h1>
                <form method="post" action="../../Controlador/Update/actualizar_cantones.php">
                    <div class="mb-3">
                        <label for="id_canton" class="form-label">Id Cantón:</label>
                        <input type="text" name="id_canton" id="id_canton" class="form-control" value="<?php echo htmlspecialchars($elCanton['id_canton']); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" name="descripcion" id="descripcion" class="form-control" value="<?php echo htmlspecialchars($elCanton['descripcion']); ?>">
                    </div>
                    <input type="submit" value="Actualizar" class="btn btn-primary">
                </form>
            </div>
        </div>
    </div>
</body>

</html>