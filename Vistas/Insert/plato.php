<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Platos</title>
    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
</head>

<body>

    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mt-5">
                <h1 class="text-center mb-4">Gestión de Platos</h1>
                <form method="post" action="../../Controlador/Insert/insertar_plato.php">

                    <div class="mb-3">
                        <label for="id_plato" class="form-label">ID Plato:</label>
                        <input type="number" class="form-control" id="id_plato" name="id_plato" required>
                    </div>
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre:</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" class="form-control" id="descripcion" name="descripcion">
                    </div>
                    <div class="mb-3">
                        <label for="precio" class="form-label">Precio:</label>
                        <input type="number" step="0.01" class="form-control" id="precio" name="precio" required>
                    </div>
                    <div class="mb-3">
                        <label for="comision" class="form-label">Comisión:</label>
                        <input type="number" step="0.01" class="form-control" id="comision" name="comision">
                    </div>
                    <div class="mb-3">
                        <label for="id_categoria" class="form-label">ID Categoría:</label>
                        <input type="number" class="form-control" id="id_categoria" name="id_categoria" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_restaurante" class="form-label">ID Restaurante:</label>
                        <input type="number" class="form-control" id="id_restaurante" name="id_restaurante" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Guardar Plato</button>
                </form>
            </div>
        </div>
    </div>

</body>

</html>