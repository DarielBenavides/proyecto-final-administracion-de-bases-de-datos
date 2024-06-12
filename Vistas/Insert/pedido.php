<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Pedidos</title>
    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css>
</head>
<body>

<div class=" container">
    <div class="row">
        <div class="col-md-6 offset-md-3 mt-5">
            <h1 class="text-center mb-4">Gestión de Pedidos</h1>
            <form method="post" action="../../Controlador/Insert/insertar_pedido.php">

                <div class="mb-3">
                    <label for="id_pedido" class="form-label">ID Pedido:</label>
                    <input type="number" class="form-control" id="id_pedido" name="id_pedido" required>
                </div>
                <div class="mb-3">
                    <label for="fecha_pedido" class="form-label">Fecha de Pedido:</label>
                    <input type="datetime-local" class="form-control" id="fecha_pedido" name="fecha_pedido" required>
                </div>
                <div class="mb-3">
                    <label for="fecha_entrega" class="form-label">Fecha de Entrega:</label>
                    <input type="datetime-local" class="form-control" id="fecha_entrega" name="fecha_entrega">
                </div>
                <div class="mb-3">
                    <label for="importe_total" class="form-label">Importe Total:</label>
                    <input type="number" step="0.01" class="form-control" id="importe_total" name="importe_total">
                </div>
                <button type="submit" class="btn btn-primary">Guardar Pedido</button>
            </form>
        </div>
    </div>
    </div>

    </body>

</html>