function guardarTipoTelefono() {
    // Obtener los valores del formulario
    var idTipoTelefono = document.getElementById("id_tipo_telefono").value;
    var tipo = document.getElementById("tipo").value;
    var descripcion = document.getElementById("descripcion").value;

    // Verificar si el campo obligatorio no está vacío
    if (!idTipoTelefono || !tipo) {
        alert('Los campos ID Tipo de Teléfono y Tipo son obligatorios.');
        return;
    }

    // Crear una nueva fila en la tabla con los valores del formulario
    var tableBody = document.getElementById("tipoTelefonoTableBody");
    var newRow = tableBody.insertRow();
    var cells = [
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell()
    ];
    cells[0].appendChild(document.createTextNode(idTipoTelefono));
    cells[1].appendChild(document.createTextNode(tipo));
    cells[2].appendChild(document.createTextNode(descripcion));

    // Limpiar el formulario después de guardar
    document.getElementById("tipoTelefonoForm").reset();
}
