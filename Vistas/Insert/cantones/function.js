function guardarCanton() {
    // Obtener los valores del formulario
    var idCanton = document.getElementById("id_canton").value;
    var nombreCanton = document.getElementById("nombre_canton").value;
    var idProvincia = document.getElementById("id_provincia").value;

    // Verificar si los campos obligatorios no están vacíos
    if (idCanton.trim() === '' || nombreCanton.trim() === '' || idProvincia.trim() === '') {
        alert('Los campos ID Cantón, Nombre del Cantón y ID Provincia son obligatorios.');
        return;
    }

    // Obtener los valores opcionales
    var idPais = document.getElementById("id_pais").value;
    var descripcion = document.getElementById("descripcion").value;

    // Crear una nueva fila en la tabla con los valores del formulario
    var tableBody = document.getElementById("cantonesTableBody");
    var newRow = tableBody.insertRow();
    var cells = [
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell()
    ];
    cells[0].appendChild(document.createTextNode(idCanton));
    cells[1].appendChild(document.createTextNode(nombreCanton));
    cells[2].appendChild(document.createTextNode(idProvincia));
    cells[3].appendChild(document.createTextNode(idPais));
    cells[4].appendChild(document.createTextNode(descripcion));

    // Limpiar el formulario después de guardar
    document.getElementById("cantonForm").reset();
}
