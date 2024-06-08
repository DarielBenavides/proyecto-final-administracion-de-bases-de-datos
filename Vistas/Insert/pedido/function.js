function guardarPedido() {
    // Obtener los valores del formulario
    var idPedido = document.getElementById("id_pedido").value;
    var fechaPedido = document.getElementById("fecha_pedido").value;
    var fechaEntrega = document.getElementById("fecha_entrega").value;
    var importeTotal = document.getElementById("importe_total").value;

    // Verificar si los campos obligatorios no están vacíos
    if (!idPedido || !fechaPedido || !fechaEntrega || !importeTotal) {
        alert('Todos los campos son obligatorios.');
        return;
    }

    // Crear una nueva fila en la tabla con los valores del formulario
    var tableBody = document.getElementById("pedidoTableBody");
    var newRow = tableBody.insertRow();
    var cells = [
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell()
    ];
    cells[0].appendChild(document.createTextNode(idPedido));
    cells[1].appendChild(document.createTextNode(fechaPedido));
    cells[2].appendChild(document.createTextNode(fechaEntrega));
    cells[3].appendChild(document.createTextNode(importeTotal));

    // Limpiar el formulario después de guardar
    document.getElementById("pedidoForm").reset();
}
