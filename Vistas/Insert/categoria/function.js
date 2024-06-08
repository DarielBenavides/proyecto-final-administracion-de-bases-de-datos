function guardarCategoria() {
    // Obtener los valores del formulario
    var idCategoria = document.getElementById("id_categoria").value;
    var descripcion = document.getElementById("descripcion").value;
    var categoria = document.getElementById("categoria").value;

    // Verificar si los campos obligatorios no están vacíos
    if (idCategoria.trim() === '' || categoria.trim() === '') {
        alert('Los campos ID Categoría y Categoría son obligatorios.');
        return;
    }

    // Crear una nueva fila en la tabla con los valores del formulario
    var tableBody = document.getElementById("categoriaTableBody");
    var newRow = tableBody.insertRow();
    var cells = [
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell()
    ];
    cells[0].appendChild(document.createTextNode(idCategoria));
    cells[1].appendChild(document.createTextNode(descripcion));
    cells[2].appendChild(document.createTextNode(categoria));

    // Limpiar el formulario después de guardar
    document.getElementById("categoriaForm").reset();
}