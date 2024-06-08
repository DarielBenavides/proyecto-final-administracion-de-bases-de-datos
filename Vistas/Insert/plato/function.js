function guardarPlato() {
    // Obtener los valores del formulario
    var idPlato = document.getElementById("id_plato").value;
    var nombre = document.getElementById("nombre").value;
    var descripcion = document.getElementById("descripcion").value;
    var precio = document.getElementById("precio").value;
    var comision = document.getElementById("comision").value;
    var idCategoria = document.getElementById("id_categoria").value;
    var idRestaurante = document.getElementById("id_restaurante").value;

    // Verificar si los campos obligatorios no están vacíos
    if (!idPlato || !nombre || !precio || !idCategoria || !idRestaurante) {
        alert('Los campos ID Plato, Nombre, Precio, ID Categoría y ID Restaurante son obligatorios.');
        return;
    }

    // Crear una nueva fila en la tabla con los valores del formulario
    var tableBody = document.getElementById("platoTableBody");
    var newRow = tableBody.insertRow();
    var cells = [
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell()
    ];
    cells[0].appendChild(document.createTextNode(idPlato));
    cells[1].appendChild(document.createTextNode(nombre));
    cells[2].appendChild(document.createTextNode(descripcion));
    cells[3].appendChild(document.createTextNode(precio));
    cells[4].appendChild(document.createTextNode(comision));
    cells[5].appendChild(document.createTextNode(idCategoria));
    cells[6].appendChild(document.createTextNode(idRestaurante));

    // Limpiar el formulario después de guardar
    document.getElementById("platoForm").reset();
}
