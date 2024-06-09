<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar Rol</title>
    <link rel="stylesheet" href="Bootstrap/css/bootstrap.css">
</head>
<body>

<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2 mt-5">
            <h1 class="text-center">Eliminar Rol</h1>
            <div id="rolDetails">
                <h3>Detalles del Rol</h3>
                <table class="table">
                    <tbody>
                        <tr>
                            <th>ID Rol:</th>
                            <td id="rolId">Valor del ID</td>
                        </tr>
                        <tr>
                            <th>Rol:</th>
                            <td id="rolNombre">Nombre del rol</td>
                        </tr>
                    </tbody>
                </table>
                <button type="button" id="eliminarRol" class="btn btn-danger">Eliminar Rol</button>
                <button type="button" id="cancelar" class="btn btn-secondary">Cancelar</button>
            </div>
        </div>
    </div>
</div>

<script>
    // Aquí puedes cargar los detalles del rol desde el servidor
    // Simulación de datos
    var rol = {
        id: 1,
        nombre: "Nombre del rol"
    };

    // Mostrar los detalles del rol
    document.getElementById("rolId").innerText = rol.id;
    document.getElementById("rolNombre").innerText = rol.nombre;
    document.getElementById("rolDetails").style.display = "block";

    document.getElementById("eliminarRol").addEventListener("click", function() {
        if (confirm("¿Estás seguro/a de eliminar este rol?")) {
            // Aquí debes realizar la lógica para eliminar el rol.
            alert("Rol eliminado exitosamente");
            // Aquí puedes redirigir al usuario a otra página o hacer cualquier otra acción necesaria.
        }
    });

    document.getElementById("cancelar").addEventListener("click", function() {
        // Puedes implementar aquí alguna acción al cancelar
        // En este ejemplo, simplemente ocultamos los detalles del rol
        document.getElementById("rolDetails").style.display = "none";
    });
</script>
</body>
</html>
