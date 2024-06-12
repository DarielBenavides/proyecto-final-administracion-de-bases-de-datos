<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barrios</title>
    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
</head>

<body>

    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mt-5">
                <h2 class="text-center mb-4">Crear Barrio</h2>
                <form method="post" action="../../Controlador/Insert/insertar_barrios.php">
                    <div class="mb-3">
                        <label for="id_barrio" class="form-label">ID Barrio:</label>
                        <input type="number" class="form-control" id="id_barrio" name="id_barrio" required>
                    </div>
                    <div class="mb-3">
                        <label for="nombre_barrio" class="form-label">Nombre del Barrio:</label>
                        <input type="text" class="form-control" id="nombre_barrio" name="nombre_barrio" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_distrito" class="form-label">ID Distrito:</label>
                        <input type="number" class="form-control" id="id_distrito" name="id_distrito" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_provincia" class="form-label">ID Provincia:</label>
                        <input type="number" class="form-control" id="id_provincia" name="id_provincia">
                    </div>
                    <div class="mb-3">
                        <label for="id_canton" class="form-label">ID Cantón:</label>
                        <input type="number" class="form-control" id="id_canton" name="id_canton">
                    </div>
                    <div class="mb-3">
                        <label for="id_pais" class="form-label">ID País:</label>
                        <input type="number" class="form-control" id="id_pais" name="id_pais">
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" class="form-control" id="descripcion" name="descripcion">
                    </div>
                    <button type="submit" class="btn btn-primary" onclick="guardarBarrio()">Guardar Barrio</button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>