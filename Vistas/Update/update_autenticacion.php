<?php
require '../../Controlador/ConexionBD.php';


$usuario = isset($_GET['usuario']) ? $_GET['usuario'] : '';

if (!$usuario) {
    die('Usuario no proporcionada.');
}


$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();


$query = "SELECT * FROM autenticacion WHERE usuario = :usuario";
$stmt = $conexion->prepare($query);
$stmt->execute(['usuario' => $usuario]);
$auteticacion = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$auteticacion) {
    die('Usuario no encontrado.');
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
    <title>Actualizar Autenticación</title>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mt-5">
                <h1 class="text-center mb-4">Actualizar Autenticación</h1>
                <form method="post" action="../../Controlador/Update/actualizar_autenticacion.php">
                    <input type="hidden" name="usuario" value="<?php echo htmlspecialchars($auteticacion['usuario']); ?>">
                    <div class="mb-3">
                        <label for="contrasena" class="form-label">Contraseña:</label>
                        <input type="password" name="contrasena" id="contrasena" class="form-control" value="<?php echo htmlspecialchars($auteticacion['contrasena']); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" name="descripcion" id="descripcion" class="form-control" value="<?php echo htmlspecialchars($auteticacion['descripcion']); ?>">
                    </div>
                    <input type="submit" value="Actualizar" class="btn btn-primary">
                </form>
            </div>
        </div>
    </div>
</body>

</html>