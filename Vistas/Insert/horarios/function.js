function guardarHorario() {
    // Obtener los valores del formulario
    var idHorario = document.getElementById("id_horario").value;
    var descripcion = document.getElementById("descripcion").value;
    var horario = document.getElementById("horario").value;
    var idRestaurante = document.getElementById("id_restaurante").value;

    // Verificar si el campo obligatorio no está vacío
    if (!idHorario || !horario) {
        alert('Los campos ID Horario y Horario son obligatorios.');
        return;
    }

    // Crear una nueva fila en la tabla con los valores del formulario
    var tableBody = document.getElementById("horarioTableBody");
    var newRow = tableBody.insertRow();
    var cells = [
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell()
    ];
    cells[0].appendChild(document.createTextNode(idHorario));
    cells[1].appendChild(document.createTextNode(descripcion));
    cells[2].appendChild(document.createTextNode(horario));
    cells[3].appendChild(document.createTextNode(idRestaurante));

    // Limpiar el formulario después de guardar
    document.getElementById("horarioForm").reset();
}
