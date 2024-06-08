function guardarCliente() {
    // Obtener los valores del formulario
    var cedula = document.getElementById("cedula").value;
    var nombre1 = document.getElementById("nombre_1").value;
    var nombre2 = document.getElementById("nombre_2").value;
    var apellido1 = document.getElementById("apellido_1").value;
    var apellido2 = document.getElementById("apellido_2").value;

    // Verificar si la cédula no está vacía
    if (cedula.trim() === '') {
        alert('La cédula es obligatoria.');
        return;
    }

    // Crear una nueva fila en la tabla con los valores del formulario
    var tableBody = document.getElementById("clienteTableBody");
    var newRow = tableBody.insertRow();
    var cells = [
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell()
    ];
    cells[0].appendChild(document.createTextNode(cedula));
    cells[1].appendChild(document.createTextNode(nombre1));
    cells[2].appendChild(document.createTextNode(nombre2));
    cells[3].appendChild(document.createTextNode(apellido1));
    cells[4].appendChild(document.createTextNode(apellido2));

    // Limpiar el formulario después de guardar
    document.getElementById("clienteForm").reset();
}