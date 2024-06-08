function guardarDireccionRestaurante() {
    // Obtener los valores del formulario
    var idDireccionRestaurante = document.getElementById("id_direccion_restaurante").value;
    var idRestaurante = document.getElementById("id_restaurante").value;
    var idProvincia = document.getElementById("id_provincia").value;
    var idCanton = document.getElementById("id_canton").value;
    var idDistrito = document.getElementById("id_distrito").value;
    var idBarrio = document.getElementById("id_barrio").value;
    var idPais = document.getElementById("id_pais").value;

    // Verificar si los campos obligatorios no están vacíos
    if (!idDireccionRestaurante || !idRestaurante || !idProvincia || !idCanton || !idDistrito || !idBarrio || !idPais) {
        alert('Todos los campos son obligatorios.');
        return;
    }

    // Crear una nueva fila en la tabla con los valores del formulario
    var tableBody = document.getElementById("direccionRestauranteTableBody");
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
    cells[0].appendChild(document.createTextNode(idDireccionRestaurante));
    cells[1].appendChild(document.createTextNode(idRestaurante));
    cells[2].appendChild(document.createTextNode(idProvincia));
    cells[3].appendChild(document.createTextNode(idCanton));
    cells[4].appendChild(document.createTextNode(idDistrito));
    cells[5].appendChild(document.createTextNode(idBarrio));
    cells[6].appendChild(document.createTextNode(idPais));

    // Limpiar el formulario después de guardar
    document.getElementById("direccionRestauranteForm").reset();
}
