<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Pedidos de Platos</title>
    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
</head>

<body>

    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mt-5">
                <h1 class="text-center mb-4">Gestión de Pedidos de Platos</h1>
                <form method="post" action="../../Controlador/Insert/insertar_pedido_plato.php">

                    <div class="mb-3">
                        <label for="id_pedido_plato" class="form-label">ID Pedido Plato:</label>
                        <input type="number" class="form-control" id="id_pedido_plato" name="id_pedido_plato" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_pedido" class="form-label">ID Pedido:</label>
                        <input type="number" class="form-control" id="id_pedido" name="id_pedido" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_plato" class="form-label">ID Plato:</label>
                        <input type="number" class="form-control" id="id_plato" name="id_plato" required>
                    </div>
                    <div class="mb-3">
                        <label for="unidades" class="form-label">Unidades:</label>
                        <input type="number" class="form-control" id="unidades" name="unidades" required>
                    </div>
                    <div class="mb-3">
                        <label for="precio_unidad" class="form-label">Precio por Unidad:</label>
                        <input type="number" step="0.01" class="form-control" id="precio_unidad" name="precio_unidad">
                    </div>
                    <button type="submit" class="btn btn-primary">Guardar Pedido Plato</button>
                </form>
            </div>
        </div>
    </div>

</body>

</html>