function guardarRestaurante() {
    // Obtener los valores del formulario
    var idRestaurante = document.getElementById("id_restaurante").value;
    var nombre = document.getElementById("nombre").value;
    var descripcion = document.getElementById("descripcion").value;

    // Verificar si el campo obligatorio no está vacío
    if (!idRestaurante) {
        alert('El campo ID Restaurante es obligatorio.');
        return;
    }

    // Crear una nueva fila en la tabla con los valores del formulario
    var tableBody = document.getElementById("restauranteTableBody");
    var newRow = tableBody.insertRow();
    var cells = [
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell()
    ];
    cells[0].appendChild(document.createTextNode(idRestaurante));
    cells[1].appendChild(document.createTextNode(nombre));
    cells[2].appendChild(document.createTextNode(descripcion));

    // Limpiar el formulario después de guardar
    document.getElementById("restauranteForm").reset();
}
