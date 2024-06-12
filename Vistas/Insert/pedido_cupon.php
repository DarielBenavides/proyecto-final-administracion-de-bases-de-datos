<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Pedidos con Cupones</title>
    <link rel="stylesheet" href="../../Bootstrap/css/bootstrap.min.css">
</head>

<body>

    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mt-5">
                <h1 class="text-center mb-4">Gestión de Pedidos con Cupones</h1>
                <form method="post" action="../../Controlador/Insert/insertar_pedido_cupon.php">

                    <div class="mb-3">
                        <label for="id_pedido_cupon" class="form-label">ID Pedido Cupón:</label>
                        <input type="number" class="form-control" id="id_pedido_cupon" name="id_pedido_cupon" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_pedido" class="form-label">ID Pedido:</label>
                        <input type="number" class="form-control" id="id_pedido" name="id_pedido" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_cupon" class="form-label">ID Cupón:</label>
                        <input type="text" class="form-control" id="id_cupon" name="id_cupon" required>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" class="form-control" id="descripcion" name="descripcion">
                    </div>
                    <button type="submit" class="btn btn-primary">Guardar Pedido Cupón</button>
                </form>
            </div>
        </div>
    </div>

</body>

</html>