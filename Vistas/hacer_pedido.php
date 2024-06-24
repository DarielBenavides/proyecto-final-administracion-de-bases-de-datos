<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit();
}

include_once ("../Controlador/ConexionBD.php");
$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();

$cedula = $_SESSION['usuario_id'];
$restaurantes = [];
$categorias = [];
$platos = [];

$stmtRestaurante = $conexion->prepare("SELECT * FROM obtener_restaurantes()");
$stmtRestaurante->execute();
$restaurantes = $stmtRestaurante->fetchAll(PDO::FETCH_ASSOC);

$stmtCategoria = $conexion->prepare("SELECT * FROM obtener_categoria()");
$stmtCategoria->execute();
$categorias = $stmtCategoria->fetchAll(PDO::FETCH_ASSOC);

$stmtPlatos = $conexion->prepare("SELECT * FROM obtener_platos()");
$stmtPlatos->execute();
$platos = $stmtPlatos->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hacer Pedido</title>
    <link rel="stylesheet" href="../Bootstrap/css/bootstrap.min.css">
</head>
<style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        background-color: #f4f4f4;
    }

    .navbar-custom {
        background-color: #333;
    }

    .navbar-custom .navbar-nav .nav-link {
        color: #f2f2f2;
    }

    .navbar-custom .navbar-nav .nav-link:hover,
    .navbar-custom .navbar-nav .dropdown:hover .nav-link {
        background-color: #ddd;
        color: black;
    }

    .navbar-custom .navbar-nav .dropdown-menu {
        background-color: #f9f9f9;
    }

    .navbar-custom .navbar-nav .dropdown-menu .dropdown-item:hover {
        background-color: #ddd;
    }
</style>

<body>
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="pedidosDropdown" role="button"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Pedidos
                        </a>
                        <div class="dropdown-menu" aria-labelledby="pedidosDropdown">
                            <a class="dropdown-item" href="pedidos_cliente.php">Mis Pedidos</a>
                            <a class="dropdown-item" href="hacer_pedido.php">Hacer Pedido</a>
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="informacionDropdown" role="button"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Mi Información
                        </a>
                        <div class="dropdown-menu" aria-labelledby="informacionDropdown">
                            <a class="dropdown-item" href="datos_usuario.php">Ver Mi Información</a>
                            <a class="dropdown-item" href="Facturacion.php">Facturación</a>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a href="../Cliente.php" class="nav-link ">Regresar</a>
                    </li>
                    <li class="nav-item">
                        <a href="../Controlador/cerrar_sesion.php" class="nav-link ">Cerrar sesión</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container">
        <h1 class="my-4">Realizar Pedido</h1>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger">
                <?= $_SESSION['error'];
                unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?= $_SESSION['success'];
                unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <form action="../Controlador/procesar_pedido.php" method="post">
            <div class="form-group">
                <label for="restaurante">Seleccione el Restaurante:</label>
                <select class="form-control" id="restaurante" name="restaurante">
                    <option value="">-- Seleccione --</option>
                    <?php foreach ($restaurantes as $restaurante): ?>
                        <option value="<?= $restaurante['p_id_restaurante'] ?>"><?= $restaurante['p_nombre'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="categoria">Seleccione la Categoría:</label>
                <select class="form-control" id="categoria" name="categoria">
                    <option value="">-- Seleccione --</option>
                    <?php foreach ($categorias as $categoria): ?>
                        <option value="<?= $categoria['p_id_categoria'] ?>"><?= $categoria['p_categoria'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="plato">Seleccione el Plato:</label>
                <select class="form-control" id="plato" name="plato">
                    <option value="">-- Seleccione --</option>
                    <?php foreach ($platos as $plato): ?>
                        <option value="<?= $plato['p_id_plato'] ?>" data-restaurante="<?= $plato['p_id_restaurante'] ?>"
                            data-categoria="<?= $plato['p_id_categoria'] ?>">
                            <?= $plato['p_nombre'] ?> - ₡<?= number_format($plato['p_precio'], 2) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="cedula">Cédula del Cliente:</label>
                <input type="text" class="form-control" id="cedula" name="cedula"
                    value="<?= htmlspecialchars($cedula) ?>" readonly>
            </div>
            <div class="form-group">
                <label for="unidades">Unidades:</label>
                <input type="number" class="form-control" id="unidades" name="unidades" min="1" required>
            </div>
            <div class="form-group">
                <label for="cupon">Cupón de Descuento:</label>
                <input class="form-control" id="cupon" name="cupon">
            </div>
            <button type="submit" class="btn btn-primary">Realizar Pedido</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#restaurante, #categoria').change(function () {
                var restaurante = $('#restaurante').val();
                var categoria = $('#categoria').val();

                $('#plato option').each(function () {
                    var $option = $(this);
                    var platoRestaurante = $option.data('restaurante');
                    var platoCategoria = $option.data('categoria');

                    if ((restaurante === "" || restaurante == platoRestaurante) &&
                        (categoria === "" || categoria == platoCategoria)) {
                        $option.show();
                    } else {
                        $option.hide();
                    }
                });
            });
        });
    </script>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>

</html>