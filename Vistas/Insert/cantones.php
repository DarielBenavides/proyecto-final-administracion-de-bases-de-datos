<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Creación de Cantones</title>
    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
</head>

<body>

    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mt-5">
                <h1 class="text-center mb-4">Creación de Cantones</h1>
                <form method="post" action="../../Controlador/Insert/insertar_cantones.php">

                    <div class="mb-3">
                        <label for="id_canton" class="form-label">ID Cantón:</label>
                        <input type="number" class="form-control" id="id_canton" name="id_canton" required>
                    </div>
                    <div class="mb-3">
                        <label for="nombre_canton" class="form-label">Nombre del Cantón:</label>
                        <input type="text" class="form-control" id="nombre_canton" name="nombre_canton" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_provincia" class="form-label">ID Provincia:</label>
                        <input type="number" class="form-control" id="id_provincia" name="id_provincia" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_pais" class="form-label">ID País:</label>
                        <input type="number" class="form-control" id="id_pais" name="id_pais">
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" class="form-control" id="descripcion" name="descripcion">
                    </div>
                    <button type="submit" class="btn btn-primary" onclick="guardarCanton()">Guardar Cantón</button>
                </form>
            </div>
        </div>
    </div>

</body>

</html>