<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios</title>

    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
</head>

<body>

    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mt-5">
                <h1 class="text-center mb-4">Gestión de Usuarios</h1>
                <form method="post" action="../../Controlador/Insert/insertar_usuario.php">
                    <div class="mb-3">
                        <label for="cedula" class="form-label">Cédula:</label>
                        <input type="text" class="form-control" id="cedula" name="cedula" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_rol" class="form-label">ID Rol:</label>
                        <input type="number" class="form-control" id="id_rol" name="id_rol" required>
                    </div>
                    <div class="mb-3">
                        <label for="nombre_1" class="form-label">Segundo Nombre:</label>
                        <input type="text" class="form-control" id="nombre_1" name="nombre_1">
                    </div>

                    <div class="mb-3">
                        <label for="nombre_2" class="form-label">Segundo Nombre:</label>
                        <input type="text" class="form-control" id="nombre_2" name="nombre_2">
                    </div>
                    <div class="mb-3">
                        <label for="apellido_1" class="form-label">Primer Apellido:</label>
                        <input type="text" class="form-control" id="apellido_1" name="apellido_1">
                    </div>
                    <div class="mb-3">
                        <label for="apellido_2" class="form-label">Segundo Apellido:</label>
                        <input type="text" class="form-control" id="apellido_2" name="apellido_2">
                    </div>
                    <button type="submit" class="btn btn-primary">Guardar Usuario</button>
                </form>
            </div>
        </div>
    </div>

</body>

</html>