<?php
require '../../Controlador/ConexionBD.php';


$idCategoria = isset($_GET['id_categoria']) ? $_GET['id_categoria'] : '';

if (!$idCategoria) {
    die('Cantón no proporcionada.');
}


$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();


$query = "SELECT * FROM categoria WHERE id_categoria = :idCategoria";
$stmt = $conexion->prepare($query);
$stmt->execute(['idCategoria' => $idCategoria]);
$laCategoria = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$laCategoria) {
    die('Cantón no encontrado.');
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
    <title>Actualizar Categoría</title>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mt-5">
                <h1 class="text-center mb-4">Actualizar Categoría</h1>
                <form method="post" action="../../Controlador/Update/actualizar_categoria.php">
                    <div class="mb-3">
                        <label for="id_categoria" class="form-label">Id Categoría:</label>
                        <input type="text" name="id_categoria" id="id_categoria" class="form-control" value="<?php echo htmlspecialchars($laCategoria['id_categoria']); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="categoria" class="form-label">Categoría:</label>
                        <input type="text" name="categoria" id="categoria" class="form-control" value="<?php echo htmlspecialchars($laCategoria['categoria']); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" name="descripcion" id="descripcion" class="form-control" value="<?php echo htmlspecialchars($laCategoria['descripcion']); ?>">
                    </div>
                    <input type="submit" value="Actualizar" class="btn btn-primary">
                </form>
            </div>
        </div>
    </div>
</body>

</html>