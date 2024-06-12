<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Tipos de Correo Electrónico</title>

    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
</head>

<body>

    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mt-5">
                <h1 class="text-center mb-4">Gestión de Tipos de Correo Electrónico</h1>
                <form method="post" action="../../Controlador/Insert/insertar_tipos_correo_electronico.php">
                    <div class="mb-3">
                        <label for="id_tipo" class="form-label">ID Tipo:</label>
                        <input type="number" class="form-control" id="id_tipo" name="id_tipo" required>
                    </div>
                    <div class="mb-3">
                        <label for="tipo" class="form-label">Tipo:</label>
                        <select class="form-control" id="tipo" name="tipo" required>
                            <option value="">Seleccione un tipo</option>
                            <option value="Trabajo">Trabajo</option>
                            <option value="Informal">Informal</option>
                            <option value="personal">personal</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" class="form-control" id="descripcion" name="descripcion">
                    </div>
                    <button type="submit" class="btn btn-primary">Guardar Tipo de Correo Electrónico</button>
                </form>
            </div>
        </div>
    </div>

</body>

</html>