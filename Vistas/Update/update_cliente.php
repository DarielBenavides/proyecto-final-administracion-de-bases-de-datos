<?php
require '../../Controlador/ConexionBD.php';


$cedula = isset($_GET['cedula']) ? $_GET['cedula'] : '';

if (!$cedula) {
    die('Cédula no proporcionada.');
}


$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();


$query = "SELECT * FROM usuario WHERE cedula = :cedula";
$stmt = $conexion->prepare($query);
$stmt->execute(['cedula' => $cedula]);
$cliente = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$cliente) {
    die('Cliente no encontrado.');
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Actualizar Cliente</title>
    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mt-5">
                <h1 class="text-center mb-4">Actualizar Cliente</h1>
                <form method="post" action="../../Controlador/Update/actualizar_cliente.php">
                    <input type="hidden" name="cedula" value="<?php echo htmlspecialchars($cliente['cedula']); ?>">
                    <div class="mb-3">
                        <label for="nombre_1" class="form-label">Primer Nombre:</label>
                        <input type="text" name="nombre_1" id="nombre_1" class="form-control" value="<?php echo htmlspecialchars($cliente['nombre_1']); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="nombre_2" class="form-label">Segundo Nombre:</label>
                        <input type="text" name="nombre_2" id="nombre_2" class="form-control" value="<?php echo htmlspecialchars($cliente['nombre_2']); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="apellido_1" class="form-label">Primer Apellido:</label>
                        <input type="text" name="apellido_1" id="apellido_1" class="form-control" value="<?php echo htmlspecialchars($cliente['apellido_1']); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="apellido_2" class="form-label">Segundo Apellido:</label>
                        <input type="text" name="apellido_2" id="apellido_2" class="form-control" value="<?php echo htmlspecialchars($cliente['apellido_2']); ?>">
                    </div>
                    
                    <input type="submit" value="Actualizar" class="btn btn-primary">
                </form>
            </div>
        </div>
    </div>
</body>

</html>