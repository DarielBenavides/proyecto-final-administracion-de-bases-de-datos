<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Restaurantes</title>

    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
</head>

<body>

    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mt-5">
                <h1 class="text-center mb-4">Gestión de Restaurantes</h1>
                <form method="post" action="../../Controlador/Insert/insertar_restaurante.php">
                    <div class="mb-3">
                        <label for="id_restaurante" class="form-label">ID Restaurante:</label>
                        <input type="number" class="form-control" id="id_restaurante" name="id_restaurante" required>
                    </div>
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre:</label>
                        <input type="text" class="form-control" id="nombre" name="nombre">
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" class="form-control" id="descripcion" name="descripcion">
                    </div>
                    <button type="submit" class="btn btn-primary">Guardar Restaurante</button>
                </form>
            </div>
        </div>
    </div>

</body>

</html>