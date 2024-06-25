<?php
include_once ("../../Controlador/ConexionBD.php");
$miConexion = new ConexionBD();

$conexion = $miConexion->ObtenerConexion();

// Obtener lista de países para el formulario
$stmt = $conexion->query("SELECT * FROM pais");
$paises = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Creación de Cantones</title>
    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
</head>

<body>

    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mt-5">
                <h1 class="text-center mb-4">Creación de Cantones</h1>
                <form method="post" action="../../Controlador/Insert/insertar_cantones.php">

                    <div class="mb-3">
                        <label for="id_canton" class="form-label">ID Cantón:</label>
                        <input type="number" class="form-control" id="id_canton" name="id_canton" required>
                    </div>
                    <div class="mb-3">
                        <label for="nombre_canton" class="form-label">Nombre del Cantón:</label>
                        <input type="text" class="form-control" id="nombre_canton" name="nombre_canton" required>
                    </div>
                    <div class="form-group">
                        <label for="id_pais">País:</label>
                        <select class="form-control" id="id_pais" name="id_pais">
                            <option value="">Seleccionar país</option>
                            <?php foreach ($paises as $pais): ?>
                                <option value="<?php echo $pais['id_pais']; ?>"><?php echo $pais['pais']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group" id="provincias_container" style="display: none;">
                        <label for="id_provincia">Provincia:</label>
                        <select class="form-control" id="id_provincia" name="id_provincia">
                            <option value="">Seleccionar provincia</option>
                            <!-- Las opciones de provincia se cargarán dinámicamente aquí -->
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" class="form-control" id="descripcion" name="descripcion">
                    </div>
                    <button type="submit" class="btn btn-primary" onclick="guardarCanton()">Guardar Cantón</button>
                </form>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function () {
            // Evento cuando cambia la selección de país
            $('#id_pais').change(function () {
                var idPais = $(this).val();

                // Si no se seleccionó ningún país, ocultar los contenedores de provincias, cantones y distritos
                if (idPais === '') {
                    $('#provincias_container').hide();
                    $('#cantones_container').hide();
                    $('#distritos_container').hide();
                    return;
                }

                // Mostrar el contenedor de provincias
                $('#provincias_container').show();

                // Hacer una solicitud AJAX para obtener las provincias del país seleccionado
                $.ajax({
                    url: 'obtener_provincias.php',
                    method: 'POST',
                    data: { id_pais: idPais },
                    dataType: 'json',
                    success: function (response) {
                        // Limpiar el select de provincias
                        $('#id_provincia').empty();
                        $('#id_provincia').append('<option value="">Seleccionar</option>');

                        // Agregar las opciones de provincias
                        $.each(response, function (index, provincia) {
                            $('#id_provincia').append('<option value="' + provincia.id_provincia + '">' + provincia.nombre_provincia + '</option>');
                        });
                    },
                    error: function (xhr, status, error) {
                        console.error('Error al obtener provincias:', error);
                        // Manejar errores aquí, como mostrar un mensaje al usuario
                    }
                });
            });

            // Evento cuando cambia la selección de provincia
            $('#id_provincia').change(function () {
                var idProvincia = $(this).val();

                // Si no se seleccionó ninguna provincia, ocultar los contenedores de cantones y distritos
                if (idProvincia === '') {
                    $('#cantones_container').hide();
                    $('#distritos_container').hide();
                    return;
                }

                // Mostrar el contenedor de cantones
                $('#cantones_container').show();

            });

        });
    </script>
</body>

</html>