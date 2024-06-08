<?php
require '../../Controlador/ConexionBD.php';


$idBarrio = isset($_GET['id_barrio']) ? $_GET['id_barrio'] : '';

if (!$idBarrio) {
    die('Barrio no proporcionada.');
}


$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();


$query = "SELECT * FROM barrios WHERE id_barrio = :idBarrio";
$stmt = $conexion->prepare($query);
$stmt->execute(['idBarrio' => $idBarrio]);
$elBarrio = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$elBarrio) {
    die('Barrio no encontrado.');
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
    <title>Actualizar descripcin´de barrio</title>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mt-5">
                <h1 class="text-center mb-4">Actualizar barrio</h1>
                <form method="post" action="../../Controlador/Update/actualizar_barrios.php">
                    <div class="mb-3">
                        <label for="id_barrio" class="form-label">ID Barrio:</label>
                        <input type="text" name="id_barrio" id="id_barrio" class="form-control" value="<?php echo htmlspecialchars($elBarrio['id_barrio']); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" name="descripcion" id="descripcion" class="form-control" value="<?php echo htmlspecialchars($elBarrio['descripcion']); ?>">
                    </div>
                    <input type="submit" value="Actualizar" class="btn btn-primary">
                </form>
            </div>
        </div>
    </div>
</body>

</html>