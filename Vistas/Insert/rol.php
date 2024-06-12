<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Roles</title>
    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>

    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mt-5">
                <h1 class="text-center mb-4">Gestión de Roles</h1>

                <div id="message"></div>

                <form id="roleForm">
                    <div class="mb-3">
                        <label for="id_rol" class="form-label">ID Rol:</label>
                        <input type="number" class="form-control" id="id_rol" name="id_rol" required>
                    </div>
                    <div class="mb-3">
                        <label for="rol" class="form-label">Rol:</label>
                        <select class="form-control" id="rol" name="rol" required>
                            <option value="">Seleccione un rol</option>
                            <option value="administrador">Administrador</option>
                            <option value="cliente">Cliente</option>
                            <option value="distribuidor">Distribuidor</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Guardar Rol</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('#roleForm').on('submit', function(e) {
                e.preventDefault();

                $.ajax({
                    type: 'POST',
                    url: '../../Controlador/Insert/insertar_rol.php',
                    data: $(this).serialize(),
                    success: function(response) {
                        $('#message').html('<div class="alert alert-success" role="alert">Rol creado correctamente.</div>');
                    },
                    error: function() {
                        $('#message').html('<div class="alert alert-danger" role="alert">Hubo un error al crear el rol.</div>');
                    }
                });
            });
        });
    </script>

</body>

</html>