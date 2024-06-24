<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Correos Electrónicos</title>
    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
</head>

<body>

    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mt-5">
                <h1 class="text-center mb-4">Registro de Correos Electrónicos</h1>
                <form method="post" action="../../Controlador/Insert/insertar_correo_electronico.php">

                    <div class="mb-3">
                        <label for="cedula" class="form-label">Cédula:</label>
                        <input type="text" class="form-control" id="cedula" name="cedula">
                    </div>
                    <div class="mb-3">
                        <label for="correo" class="form-label">Correo Electrónico:</label>
                        <input type="email" class="form-control" id="correo" name="correo_electronico" required>
                    </div>
                    <div class="mb-3">
                        <label for="tipo_correo" class="form-label">Tipo de Correo:</label>
                        <select class="form-control" id="tipo" name="tipo" required>
                            <option value="">Seleccione un tipo</option>
                            <option value="Trabajo">Trabajo</option>
                            <option value="Informal">Informal</option>
                            <option value="Personal">Personal</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" class="form-control" id="descripcion" name="descripcion">
                    </div>
                    <button type="submit" class="btn btn-primary" onclick="guardarCorreo()">Guardar Correo Electrónico</button>
                </form>
            </div>
        </div>
    </div>


</body>

</html>