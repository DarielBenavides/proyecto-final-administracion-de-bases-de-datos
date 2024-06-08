function guardarBarrio() {
    // Obtener los valores del formulario
    var idBarrio = document.getElementById("id_barrio").value;
    var nombreBarrio = document.getElementById("nombre_barrio").value;
    var idDistrito = document.getElementById("id_distrito").value;

    // Verificar si los campos obligatorios están vacíos
    if (idBarrio.trim() === '' || nombreBarrio.trim() === '' || idDistrito.trim() === '') {
        alert('Los campos ID Barrio, Nombre del Barrio y ID Distrito son obligatorios.');
        return;
    }

    // Obtener los valores opcionales
    var idProvincia = document.getElementById("id_provincia").value;
    var idCanton = document.getElementById("id_canton").value;
    var idPais = document.getElementById("id_pais").value;
    var descripcion = document.getElementById("descripcion").value;

    // Crear una nueva fila en la tabla con los valores del formulario
    var tableBody = document.getElementById("barriosTableBody");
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
    cells[0].appendChild(document.createTextNode(idBarrio));
    cells[1].appendChild(document.createTextNode(nombreBarrio));
    cells[2].appendChild(document.createTextNode(idDistrito));
    cells[3].appendChild(document.createTextNode(idProvincia));
    cells[4].appendChild(document.createTextNode(idCanton));
    cells[5].appendChild(document.createTextNode(idPais));
    cells[6].appendChild(document.createTextNode(descripcion));

    // Limpiar el formulario después de guardar
    document.getElementById("barrioForm").reset();
}