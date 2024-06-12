<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Creación de Categorías</title>
    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
</head>

<body>

    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mt-5">
                <h1 class="text-center mb-4">Creación de Categorías</h1>
                <form method="post" action="../../Controlador/Insert/insertar_categoria.php">

                    <div class="mb-3">
                        <label for="id_categoria" class="form-label">ID Categoría:</label>
                        <input type="number" class="form-control" id="id_categoria" name="id_categoria" required>
                    </div>
                    <div class="mb-3">
                        <label for="categoria" class="form-label">Categoría:</label>
                        <input type="text" class="form-control" id="categoria" name="categoria" required>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" class="form-control" id="descripcion" name="descripcion">
                    </div>

                    <button type="submit" class="btn btn-primary" onclick="InsertarCategoria()">Guardar categoria</button>
                </form>
            </div>
        </div>
    </div>

</body>

</html>