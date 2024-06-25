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
    <title>Barrios</title>
    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
</head>

<body>

    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mt-5">
                <h2 class="text-center mb-4">Crear Barrio</h2>
                <form method="post" action="../../Controlador/Insert/insertar_barrios.php">
                    <div class="mb-3">
                        <label for="id_barrio" class="form-label">ID Barrio:</label>
                        <input type="number" class="form-control" id="id_barrio" name="id_barrio" required>
                    </div>
                    <div class="mb-3">
                        <label for="nombre_barrio" class="form-label">Nombre del Barrio:</label>
                        <input type="text" class="form-control" id="nombre_barrio" name="nombre_barrio" required>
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

                    <div class="form-group" id="cantones_container" style="display: none;">
                        <label for="id_canton">Cantón:</label>
                        <select class="form-control" id="id_canton" name="id_canton">
                            <option value="">Seleccionar cantón</option>
                            <!-- Las opciones de cantón se cargarán dinámicamente aquí -->
                        </select>
                    </div>

                    <div class="form-group" id="distritos_container" style="display: none;">
                        <label for="id_distrito">Distrito:</label>
                        <select class="form-control" id="id_distrito" name="id_distrito">
                            <option value="">Seleccionar distrito</option>
                            <!-- Las opciones de distritos se cargarán dinámicamente aquí -->
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" class="form-control" id="descripcion" name="descripcion">
                    </div>
                    <button type="submit" class="btn btn-primary" onclick="guardarBarrio()">Guardar Barrio</button>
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
                    data: {
                        id_pais: idPais
                    },
                    dataType: 'json',
                    success: function (response) {
                        // Limpiar el select de provincias
                        $('#id_provincia').empty();
                        $('#id_provincia').append('<option value="">Seleccionar</option>');

                        // Agregar las opciones de provincias
                        $.each(response, function (index, provincia) {
                            $('#id_provincia').append('<option value="' + provincia
                                .id_provincia + '">' + provincia.nombre_provincia +
                                '</option>');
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

                // Hacer una solicitud AJAX para obtener los cantones de la provincia seleccionada
                $.ajax({
                    url: 'obtener_cantones.php',
                    method: 'POST',
                    data: {
                        id_provincia: idProvincia
                    },
                    dataType: 'json',
                    success: function (response) {
                        // Limpiar el select de cantones
                        $('#id_canton').empty();
                        $('#id_canton').append('<option value="">Seleccionar</option>');

                        // Agregar las opciones de cantones
                        $.each(response, function (index, canton) {
                            $('#id_canton').append('<option value="' + canton
                                .id_canton + '">' + canton.nombre_canton +
                                '</option>');
                        });
                    },
                    error: function (xhr, status, error) {
                        console.error('Error al obtener cantones:', error);
                        // Manejar errores aquí, como mostrar un mensaje al usuario
                    }
                });
            });

            // Evento cuando cambia la selección de cantón
            $('#id_canton').change(function () {
                var idCanton = $(this).val();

                // Si no se seleccionó ningún cantón, ocultar el contenedor de distritos
                if (idCanton === '') {
                    $('#distritos_container').hide();
                    return;
                }

                // Mostrar el contenedor de distritos
                $('#distritos_container').show();

                // Hacer una solicitud AJAX para obtener los distritos del cantón seleccionado
                $.ajax({
                    url: 'obtener_distritos.php',
                    method: 'POST',
                    data: {
                        id_canton: idCanton
                    },
                    dataType: 'json',
                    success: function (response) {
                        // Limpiar el select de distritos
                        $('#id_distrito').empty();
                        $('#id_distrito').append('<option value="">Seleccionar</option>');

                        // Agregar las opciones de distritos
                        $.each(response, function (index, distrito) {
                            $('#id_distrito').append('<option value="' + distrito
                                .id_distrito + '">' + distrito.nombre_distrito +
                                '</option>');
                        });
                    },
                    error: function (xhr, status, error) {
                        console.error('Error al obtener distritos:', error);
                        // Manejar errores aquí, como mostrar un mensaje al usuario
                    }
                });
            });
        });
    </script>


</body>

</html>