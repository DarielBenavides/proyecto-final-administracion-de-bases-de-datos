function guardarTelefono() {
    // Obtener los valores del formulario
    var idTelefono = document.getElementById("id_telefono").value;
    var cedula = document.getElementById("cedula").value;
    var telefono = document.getElementById("telefono").value;
    var descripcion = document.getElementById("descripcion").value;
    var idTipoTelefono = document.getElementById("id_tipo_telefono").value;

    // Verificar si el campo obligatorio no está vacío
    if (!idTelefono || !cedula) {
        alert('Los campos ID Teléfono y Cédula son obligatorios.');
        return;
    }

    // Crear una nueva fila en la tabla con los valores del formulario
    var tableBody = document.getElementById("telefonoTableBody");
    var newRow = tableBody.insertRow();
    var cells = [
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell()
    ];
    cells[0].appendChild(document.createTextNode(idTelefono));
    cells[1].appendChild(document.createTextNode(cedula));
    cells[2].appendChild(document.createTextNode(telefono));
    cells[3].appendChild(document.createTextNode(descripcion));
    cells[4].appendChild(document.createTextNode(idTipoTelefono));

    // Limpiar el formulario después de guardar
    document.getElementById("telefonoForm").reset();
}
