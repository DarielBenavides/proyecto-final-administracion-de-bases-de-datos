<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
    <title>Actualizar Área de Cobertura</title>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mt-5">
                <h1 class="text-center mb-4">Insertar Área de Cobertura</h1>
                <form method="post" action="../../Controlador/Insert/insertar_area_cobertura.php">
                <div class="mb-3">
                        <label for="id_area_cobertura" class="form-label">ID Area Cobertura:</label>
                        <input type="number" name="id_area_cobertura" id="id_area_cobertura" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_restaurante" class="form-label">ID Restaurante:</label>
                        <input type="number" name="id_restaurante" id="id_restaurante" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_provincia" class="form-label">ID Provincia:</label>
                        <input type="number" name="id_provincia" id="id_provincia" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_canton" class="form-label">ID Cantón:</label>
                        <input type="number" name="id_canton" id="id_canton" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_distrito" class="form-label">ID Distrito:</label>
                        <input type="number" name="id_distrito" id="id_distrito" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_pais" class="form-label">ID País:</label>
                        <input type="number" name="id_pais" id="id_pais" class="form-control" required>
                    </div>
                    <div class="container">
                        <input type="submit" value="Agregar" class="btn btn-primary">
                        <a href="../VerAreaCobertura.php" class="btn btn-primary">Regresar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>