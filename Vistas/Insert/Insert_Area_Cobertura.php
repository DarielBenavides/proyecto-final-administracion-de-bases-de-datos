<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Áreas de Cobertura de Restaurantes</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>

    <h1>Áreas de Cobertura de Restaurantes</h1>

    <div class="container">
        <form id="coberturaForm">
            <label for="id_area_cobertura">ID Área de Cobertura:</label>
            <input type="number" id="id_area_cobertura" name="id_area_cobertura" required><br><br>

            <label for="id_restaurante">ID Restaurante:</label>
            <input type="number" id="id_restaurante" name="id_restaurante" required><br><br>

            <label for="id_provincia">ID Provincia:</label>
            <input type="number" id="id_provincia" name="id_provincia" required><br><br>

            <label for="id_canton">ID Cantón:</label>
            <input type="number" id="id_canton" name="id_canton" required><br><br>

            <label for="id_distrito">ID Distrito:</label>
            <input type="number" id="id_distrito" name="id_distrito" required><br><br>

            <label for="id_pais">ID País:</label>
            <input type="number" id="id_pais" name="id_pais"><br><br>

            <button type="button" onclick="guardar()">Guardar Área de Cobertura</button>
        </form>
    </div>

    <div class="container">
        <h2>Áreas de Cobertura Guardadas</h2>
        <table id="coberturaTable">
            <thead>
                <tr>
                    <th>ID Área de Cobertura</th>
                    <th>ID Restaurante</th>
                    <th>ID Provincia</th>
                    <th>ID Cantón</th>
                    <th>ID Distrito</th>
                    <th>ID País</th>
                </tr>
            </thead>
            <tbody id="coberturaTableBody">
                <!-- Las áreas de cobertura se llenarán dinámicamente aquí -->
            </tbody>
        </table>
    </div>

    <script src="function.js"></script>

</body>

</html>