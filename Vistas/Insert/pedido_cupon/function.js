function guardarPedidoCupon() {
    // Obtener los valores del formulario
    var idPedidoCupon = document.getElementById("id_pedido_cupon").value;
    var idPedido = document.getElementById("id_pedido").value;
    var idCupon = document.getElementById("id_cupon").value;
    var descripcion = document.getElementById("descripcion").value;

    // Verificar si los campos obligatorios no están vacíos
    if (!idPedidoCupon || !idPedido || !idCupon) {
        alert('Los campos ID Pedido-Cupón, ID Pedido y ID Cupón son obligatorios.');
        return;
    }

    // Crear una nueva fila en la tabla con los valores del formulario
    var tableBody = document.getElementById("pedidoCuponTableBody");
    var newRow = tableBody.insertRow();
    var cells = [
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell()
    ];
    cells[0].appendChild(document.createTextNode(idPedidoCupon));
    cells[1].appendChild(document.createTextNode(idPedido));
    cells[2].appendChild(document.createTextNode(idCupon));
    cells[3].appendChild(document.createTextNode(descripcion));

    // Limpiar el formulario después de guardar
    document.getElementById("pedidoCuponForm").reset();
}
