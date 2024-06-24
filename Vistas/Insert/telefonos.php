<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Teléfonos</title>

    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
</head>

<body>

    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mt-5">
                <h1 class="text-center mb-4">Gestión de Teléfonos</h1>
                <form method="post" action="../../Controlador/Insert/insertar_telefonos.php">

                    <div class="mb-3">
                        <label for="cedula" class="form-label">Cédula:</label>
                        <input type="text" class="form-control" id="cedula" name="cedula" required>
                    </div>
                    <div class="mb-3">
                        <label for="telefono" class="form-label">Teléfono:</label>
                        <input type="text" class="form-control" id="telefono" name="telefono">
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" class="form-control" id="descripcion" name="descripcion">
                    </div>
                    <div class="mb-3">
                        <label for="id_tipo_telefono" class="form-label">Tipo de Teléfono:</label>
                        <select class="form-control" id="tipo" name="tipo" required>
                            <option value="">Seleccione un tipo</option>
                            <option value="Trabajo">Trabajo</option>
                            <option value="Informal">Informal</option>
                            <option value="personal">personal</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Guardar Teléfono</button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>