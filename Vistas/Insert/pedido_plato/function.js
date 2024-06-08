function guardarPedidoPlato() {
    // Obtener los valores del formulario
    var idPedidoPlato = document.getElementById("id_pedido_plato").value;
    var idPedido = document.getElementById("id_pedido").value;
    var idPlato = document.getElementById("id_plato").value;
    var unidades = document.getElementById("unidades").value;
    var precioUnidad = document.getElementById("precio_unidad").value;

    // Verificar si los campos obligatorios no están vacíos
    if (!idPedidoPlato || !idPedido || !idPlato || !unidades || !precioUnidad) {
        alert('Todos los campos son obligatorios.');
        return;
    }

    // Crear una nueva fila en la tabla con los valores del formulario
    var tableBody = document.getElementById("pedidoPlatoTableBody");
    var newRow = tableBody.insertRow();
    var cells = [
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell()
    ];
    cells[0].appendChild(document.createTextNode(idPedidoPlato));
    cells[1].appendChild(document.createTextNode(idPedido));
    cells[2].appendChild(document.createTextNode(idPlato));
    cells[3].appendChild(document.createTextNode(unidades));
    cells[4].appendChild(document.createTextNode(precioUnidad));

    // Limpiar el formulario después de guardar
    document.getElementById("pedidoPlatoForm").reset();
}
