function guardarDistrito() {
    // Obtener los valores del formulario
    var idDistrito = document.getElementById("id_distrito").value;
    var nombreDistrito = document.getElementById("nombre_distrito").value;
    var idCanton = document.getElementById("id_canton").value;
    var idProvincia = document.getElementById("id_provincia").value;
    var idPais = document.getElementById("id_pais").value;
    var descripcion = document.getElementById("descripcion").value;

    // Verificar si los campos obligatorios no están vacíos
    if (!idDistrito || !nombreDistrito || !idCanton || !idProvincia || !idPais) {
        alert('Los campos ID Distrito, Nombre Distrito, ID Cantón, ID Provincia y ID País son obligatorios.');
        return;
    }

    // Crear una nueva fila en la tabla con los valores del formulario
    var tableBody = document.getElementById("distritoTableBody");
    var newRow = tableBody.insertRow();
    var cells = [
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell()
    ];
    cells[0].appendChild(document.createTextNode(idDistrito));
    cells[1].appendChild(document.createTextNode(nombreDistrito));
    cells[2].appendChild(document.createTextNode(idCanton));
    cells[3].appendChild(document.createTextNode(idProvincia));
    cells[4].appendChild(document.createTextNode(idPais));
    cells[5].appendChild(document.createTextNode(descripcion));

    // Limpiar el formulario después de guardar
    document.getElementById("distritoForm").reset();
}
