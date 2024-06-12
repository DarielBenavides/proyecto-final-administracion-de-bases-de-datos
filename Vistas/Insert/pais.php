<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Países</title>
    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
</head>

<body>

    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mt-5">
                <h1 class="text-center mb-4">Gestión de Países</h1>
                <form method="post" action="../../Controlador/Insert/insertar_pais.php">
                    <form id="paisForm">
                        <div class="mb-3">
                            <label for="id_pais" class="form-label">ID País:</label>
                            <input type="number" class="form-control" id="id_pais" name="id_pais" required>
                        </div>
                        <div class="mb-3">
                            <label for="pais" class="form-label">País:</label>
                            <input type="text" class="form-control" id="pais" name="pais" required>
                        </div>
                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción:</label>
                            <input type="text" class="form-control" id="descripcion" name="descripcion">
                        </div>
                        <button type="submit" class="btn btn-primary">Guardar País</button>
                    </form>
            </div>
        </div>
    </div>


</body>

</html>