function guardarProvincia() {
    // Obtener los valores del formulario
    var idProvincia = document.getElementById("id_provincia").value;
    var nombre = document.getElementById("nombre").value;
    var idPais = document.getElementById("id_pais").value;
    var descripcion = document.getElementById("descripcion").value;

    // Verificar si los campos obligatorios no están vacíos
    if (!idProvincia || !nombre) {
        alert('Los campos ID Provincia y Nombre Provincia son obligatorios.');
        return;
    }

    // Crear una nueva fila en la tabla con los valores del formulario
    var tableBody = document.getElementById("provinciaTableBody");
    var newRow = tableBody.insertRow();
    var cells = [
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell()
    ];
    cells[0].appendChild(document.createTextNode(idProvincia));
    cells[1].appendChild(document.createTextNode(nombre));
    cells[2].appendChild(document.createTextNode(idPais));
    cells[3].appendChild(document.createTextNode(descripcion));

    // Limpiar el formulario después de guardar
    document.getElementById("provinciaForm").reset();
}
