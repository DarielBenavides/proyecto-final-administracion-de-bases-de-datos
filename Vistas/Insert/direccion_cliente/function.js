function guardarDireccion() {
    // Obtener los valores del formulario
    var idDireccion = document.getElementById("id_direccion").value;
    var idProvincia = document.getElementById("id_provincia").value;
    var idCanton = document.getElementById("id_canton").value;
    var idDistrito = document.getElementById("id_distrito").value;
    var idBarrio = document.getElementById("id_barrio").value;
    var idPais = document.getElementById("id_pais").value;
    var cedula = document.getElementById("cedula").value;

    // Verificar si los campos obligatorios no están vacíos
    if (!idDireccion || !idProvincia || !idCanton || !idDistrito || !idBarrio || !cedula) {
        alert('Todos los campos son obligatorios, excepto ID País.');
        return;
    }

    // Crear una nueva fila en la tabla con los valores del formulario
    var tableBody = document.getElementById("direccionTableBody");
    var newRow = tableBody.insertRow();
    var cells = [
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell()
    ];
    cells[0].appendChild(document.createTextNode(idDireccion));
    cells[1].appendChild(document.createTextNode(idProvincia));
    cells[2].appendChild(document.createTextNode(idCanton));
    cells[3].appendChild(document.createTextNode(idDistrito));
    cells[4].appendChild(document.createTextNode(idBarrio));
    cells[5].appendChild(document.createTextNode(idPais));
    cells[6].appendChild(document.createTextNode(cedula));

    // Limpiar el formulario después de guardar
    document.getElementById("direccionForm").reset();
}