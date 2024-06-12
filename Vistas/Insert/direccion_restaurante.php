<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Agregar Dirección del Restaurante</title>
    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
</head>

<body>
    <div class="container">
        <h2 class="display-4">Agregar Dirección del Restaurante</h2>
        <form action="../../Controlador/Insert/insertar_direccion_restaurante.php" method="post">
            <div class="mb-3">
                <label for="id_restaurante">ID Restaurante</label>
                <input type="number" class="form-control" id="id_restaurante" name="id_restaurante" required>
            </div>
            <div class="mb-3">
                <label for="id_provincia">ID Provincia</label>
                <input type="number" class="form-control" id="id_provincia" name="id_provincia" required>
            </div>
            <div class="mb-3">
                <label for="id_canton">ID Cantón</label>
                <input type="number" class="form-control" id="id_canton" name="id_canton" required>
            </div>
            <div class="mb-3">
                <label for="id_distrito">ID Distrito</label>
                <input type="number" class="form-control" id="id_distrito" name="id_distrito" required>
            </div>
            <div class="mb-3">
                <label for="id_barrio">ID Barrio</label>
                <input type="number" class="form-control" id="id_barrio" name="id_barrio" required>
            </div>
            <div class="mb-3">
                <label for="id_pais">ID País</label>
                <input type="number" class="form-control" id="id_pais" name="id_pais" required>
            </div>
            <button type="submit" class="btn btn-primary">Guardar Dirección</button>
        </form>
    </div>
</body>

</html>