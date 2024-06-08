function guardarUsuario() {
    // Obtener los valores del formulario
    var usuario = document.getElementById("usuario").value;
    var contrasena = '**********'; // Contraseña predeterminada
    var cedula = document.getElementById("cedula").value;
    var descripcion = document.getElementById("descripcion").value;

    // Verificar si el campo de usuario no está vacío
    if (usuario.trim() === '') {
        alert('El campo de usuario no puede estar vacío.');
        return;
    }

    // Crear una nueva fila en la tabla con los valores del formulario
    var tableBody = document.getElementById("usuariosTableBody");
    var newRow = tableBody.insertRow();
    var cells = [
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell(),
        newRow.insertCell()
    ];
    cells[0].appendChild(document.createTextNode(usuario));
    cells[1].appendChild(document.createTextNode(contrasena));
    cells[2].appendChild(document.createTextNode(cedula));
    cells[3].appendChild(document.createTextNode(descripcion));

    // Limpiar el formulario después de guardar
    document.getElementById("usuarioForm").reset();
}