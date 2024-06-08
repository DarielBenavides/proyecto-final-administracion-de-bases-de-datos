function guardarEstadoPedidoCliente() {
    // Obtener los valores del formulario
    var idPedidoCliente = document.getElementById("id_pedido_cliente").value;
    var cedula = document.getElementById("cedula").value;
    var idPedido = document.getElementById("id_pedido").value;
    var estado = document.getElementById("estado").value;
    var descripcion = document.getElementById("descripcion").value;

    // Verificar si los campos obligatorios no están vacíos
    if (!idPedidoCliente || !cedula || !idPedido) {
        alert('Los campos ID Pedido Cliente, Cédula y ID Pedido son obligatorios.');
        return;
    }

    // Crear una nueva fila en la tabla con los valores del formulario
    var tableBody = document.getElementById("estadoPedidoClienteTableBody");
    var newRow = tableBody.insertRow();
    var cells = [
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell()
    ];
    cells[0].appendChild(document.createTextNode(idPedidoCliente));
    cells[1].appendChild(document.createTextNode(cedula));
    cells[2].appendChild(document.createTextNode(idPedido));
    cells[3].appendChild(document.createTextNode(estado));
    cells[4].appendChild(document.createTextNode(descripcion));

    // Limpiar el formulario después de guardar
    document.getElementById("estadoPedidoClienteForm").reset();
}
