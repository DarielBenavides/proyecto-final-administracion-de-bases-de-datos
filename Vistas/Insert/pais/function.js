function guardarPais() {
    // Obtener los valores del formulario
    var idPais = document.getElementById("id_pais").value;
    var pais = document.getElementById("pais").value;
    var descripcion = document.getElementById("descripcion").value;

    // Verificar si el campo obligatorio no está vacío
    if (!idPais || !pais) {
        alert('Los campos ID País y País son obligatorios.');
        return;
    }

    // Crear una nueva fila en la tabla con los valores del formulario
    var tableBody = document.getElementById("paisTableBody");
    var newRow = tableBody.insertRow();
    var cells = [
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell()
    ];
    cells[0].appendChild(document.createTextNode(idPais));
    cells[1].appendChild(document.createTextNode(pais));
    cells[2].appendChild(document.createTextNode(descripcion));

    // Limpiar el formulario después de guardar
    document.getElementById("paisForm").reset();
}
