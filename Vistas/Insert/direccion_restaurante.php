
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Dirección del Restaurante</title>
    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
</head>

<body>

    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mt-5">
                <h1 class="text-center mb-4">Agregar Dirección del Restaurante</h1>
                <form method="post" action="../../Controlador/Insert/insertar_direccion_restaurante.php">

                    <div class="mb-3">
                        <label for="id_restaurante">ID Restaurante</label>
                        <input type="number" class="form-control" id="id_restaurante" name="id_restaurante" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_provincia">ID Provincia</label>
                        <input type="number" class="form-control" id="id_provincia" name="id_provincia">
                    </div>
                    <div class="mb-3">
                        <label for="id_canton">ID Cantón</label>
                        <input type="number" class="form-control" id="id_canton" name="id_canton">
                    </div>
                    <div class="mb-3">
                        <label for="id_distrito">ID Distrito</label>
                        <input type="number" class="form-control" id="id_distrito" name="id_distrito">
                    </div>
                    <div class="mb-3">
                        <label for="id_barrio">ID Barrio</label>
                        <input type="number" class="form-control" id="id_barrio" name="id_barrio">
                    </div>
                    <div class="mb-3">
                        <label for="id_pais">ID País</label>
                        <input type="number" class="form-control" id="id_pais" name="id_pais">
                    </div>
                    <button type="submit" class="btn btn-primary" onclick="guardarCupon()">Guardar Dirección</button>
                </form>
            </div>
        </div>
    </div>


</body>

</html>