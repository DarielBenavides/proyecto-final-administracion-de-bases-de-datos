function guardarTipoCorreo() {
    // Obtener los valores del formulario
    var idTipo = document.getElementById("id_tipo").value;
    var tipo = document.getElementById("tipo").value;
    var descripcion = document.getElementById("descripcion").value;

    // Verificar si el campo obligatorio no está vacío
    if (!idTipo || !tipo) {
        alert('Los campos ID Tipo y Tipo son obligatorios.');
        return;
    }

    // Crear una nueva fila en la tabla con los valores del formulario
    var tableBody = document.getElementById("tipoCorreoTableBody");
    var newRow = tableBody.insertRow();
    var cells = [
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell()
    ];
    cells[0].appendChild(document.createTextNode(idTipo));
    cells[1].appendChild(document.createTextNode(tipo));
    cells[2].appendChild(document.createTextNode(descripcion));

    // Limpiar el formulario después de guardar
    document.getElementById("tipoCorreoForm").reset();
}
