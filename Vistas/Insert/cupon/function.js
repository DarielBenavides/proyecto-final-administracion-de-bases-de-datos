function guardarCupon() {
    // Obtener los valores del formulario
    var idCupon = document.getElementById("id_cupon").value;
    var fechaCaducidad = document.getElementById("fecha_caducidad").value;
    var porcentajeDescuento = document.getElementById("porcentaje_descuento").value;
    var descripcion = document.getElementById("descripcion").value;

    // Verificar si los campos obligatorios no están vacíos
    if (!idCupon || !porcentajeDescuento) {
        alert('Los campos ID Cupón y Porcentaje de Descuento son obligatorios.');
        return;
    }

    // Crear una nueva fila en la tabla con los valores del formulario
    var tableBody = document.getElementById("cuponTableBody");
    var newRow = tableBody.insertRow();
    var cells = [
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell()
    ];
    cells[0].appendChild(document.createTextNode(idCupon));
    cells[1].appendChild(document.createTextNode(fechaCaducidad));
    cells[2].appendChild(document.createTextNode(porcentajeDescuento + "%"));
    cells[3].appendChild(document.createTextNode(descripcion));

    // Limpiar el formulario después de guardar
    document.getElementById("cuponForm").reset();
}