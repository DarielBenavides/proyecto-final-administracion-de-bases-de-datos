<?php
include_once ("../../Controlador/ConexionBD.php");
$miConexion = new ConexionBD();

$conexion = $miConexion->ObtenerConexion();

// Obtener lista de países para el formulario
$stmt = $conexion->query("SELECT * FROM pais");
$paises = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Provincias</title>
    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
</head>

<body>

    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mt-5">
                <h1 class="text-center mb-4">Gestión de Provincias</h1>
                <form method="post" action="../../Controlador/Insert/insertar_provincias.php">

                    <div class="mb-3">
                        <label for="id_provincia" class="form-label">ID Provincia:</label>
                        <input type="number" class="form-control" id="id_provincia" name="id_provincia" required>
                    </div>
                    <div class="mb-3">
                        <label for="nombre_provincia" class="form-label">Nombre Provincia:</label>
                        <input type="text" class="form-control" id="nombre_provincia" name="nombre_provincia" required>
                    </div>
                    <div class="form-group">
                        <label for="id_pais">País:</label>
                        <select class="form-control" id="id_pais" name="id_pais">
                            <option value="">Seleccionar país</option>
                            <?php foreach ($paises as $pais): ?>
                                <option value="<?php echo $pais['id_pais']; ?>"><?php echo $pais['pais']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" class="form-control" id="descripcion" name="descripcion">
                    </div>
                    <button type="submit" class="btn btn-primary">Guardar Provincia</button>
                </form>
            </div>
        </div>
    </div>

</body>

</html>