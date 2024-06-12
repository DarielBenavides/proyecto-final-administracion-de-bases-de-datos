<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Estados de Pedidos de Clientes</title>
    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
</head>

<body>

    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mt-5">
                <h1 class="text-center mb-4">Gestión de Estados de Pedidos de Clientes</h1>
                <form method="post" action="../../Controlador/Insert/insertar_estado_pedido_cliente.php">

                    <div class="mb-3">
                        <label for="id_pedido_cliente" class="form-label">ID Pedido Cliente:</label>
                        <input type="number" class="form-control" id="id_pedido_cliente" name="id_pedido_cliente" required>
                    </div>
                    <div class="mb-3">
                        <label for="cedula" class="form-label">Cédula:</label>
                        <input type="text" class="form-control" id="cedula" name="cedula" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_pedido" class="form-label">ID Pedido:</label>
                        <input type="number" class="form-control" id="id_pedido" name="id_pedido" required>
                    </div>
                    <div class="mb-3">
                        <label for="estado" class="form-label">Estado:</label>
                        <input type="text" class="form-control" id="estado" name="estado">
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" class="form-control" id="descripcion" name="descripcion">
                    </div>
                    <button type="submit" class="btn btn-primary">Guardar Estado de Pedido de Cliente</button>
                </form>
            </div>
        </div>
    </div>

</body>

</html>