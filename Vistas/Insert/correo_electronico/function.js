function guardarCorreo() {
    // Obtener los valores del formulario
    var idCorreo = document.getElementById("id_correo").value;
    var cedula = document.getElementById("cedula").value;
    var correo = document.getElementById("correo").value;
    var tipoCorreo = document.getElementById("tipo_correo").value;
    var descripcion = document.getElementById("descripcion").value;

    // Verificar si el correo electrónico no está vacío
    if (idCorreo.trim() === '') {
        alert('El Id del correo electrónico es obligatorio.');
        return;
    }

    // Crear una nueva fila en la tabla con los valores del formulario
    var tableBody = document.getElementById("correoTableBody");
    var newRow = tableBody.insertRow();
    var cells = [
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell()
    ];
    cells[0].appendChild(document.createTextNode(idCorreo));
    cells[1].appendChild(document.createTextNode(cedula));
    cells[2].appendChild(document.createTextNode(correo));
    cells[3].appendChild(document.createTextNode(tipoCorreo));
    cells[4].appendChild(document.createTextNode(descripcion));

    // Limpiar el formulario después de guardar
    document.getElementById("correoForm").reset();
}