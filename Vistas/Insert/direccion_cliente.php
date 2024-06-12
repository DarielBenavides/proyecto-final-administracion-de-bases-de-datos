<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Direcciones de Clientes</title>
    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
</head>

<body>

    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mt-5">
                <h1 class="text-center mb-4">Gestión de Direcciones de Clientes</h1>
                <form method="post" action="../../Controlador/Insert/insertar_direccion_cliente.php">
                    <div class="mb-3">
                        <label for="id_provincia" class="form-label">ID Provincia:</label>
                        <input type="number" class="form-control" id="id_provincia" name="id_provincia" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_canton" class="form-label">ID Cantón:</label>
                        <input type="number" class="form-control" id="id_canton" name="id_canton" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_distrito" class="form-label">ID Distrito:</label>
                        <input type="number" class="form-control" id="id_distrito" name="id_distrito" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_barrio" class="form-label">ID Barrio:</label>
                        <input type="number" class="form-control" id="id_barrio" name="id_barrio" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_pais" class="form-label">ID País:</label>
                        <input type="number" class="form-control" id="id_pais" name="id_pais">
                    </div>
                    <div class="mb-3">
                        <label for="cedula" class="form-label">Cédula del Cliente:</label>
                        <input type="text" class="form-control" id="cedula" name="cedula" required>
                    </div>
                    <button type="submit" class="btn btn-primary" onclick="guardarDireccion()">Guardar Dirección</button>
                </form>
            </div>
        </div>
    </div>

</body>

</html>