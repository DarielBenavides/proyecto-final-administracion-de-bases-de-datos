<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú Desplegable</title>
    <!-- Bootstrap CSS -->
    <link href="Bootstrap/css/bootstrap.min.css" rel="stylesheet">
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
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="#">Mi Aplicación</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="pedidosDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Pedidos
                        </a>
                        <div class="dropdown-menu" aria-labelledby="pedidosDropdown">
                            <a class="dropdown-item" href="#">Mis Pedidos</a>
                            <a class="dropdown-item" href="#">Crear Pedido</a>
                            <a class="dropdown-item" href="#">Cancelar Pedido</a>
                            <a class="dropdown-item" href="#">Pedido En Curso</a>
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="informacionDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Mi Información
                        </a>
                        <div class="dropdown-menu" aria-labelledby="informacionDropdown">
                            <a class="dropdown-item" href="Vistas/datos_cliente.php">Ver Mi Información</a>
                            <a class="dropdown-item" href="#">Editar Mi Información</a>
                            <a class="dropdown-item" href="Vistas/Facturacion.php">Facturación</a>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a href="Controlador/cerrar_sesion.php" class="nav-link ">Cerrar sesión</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
        // Función para mostrar la alerta si existe
        <?php if (isset($_SESSION['alerta'])) : ?>
            alert("<?php echo $_SESSION['alerta']; ?>");
            <?php unset($_SESSION['alerta']); // Limpiar la variable de sesión después de mostrar la alerta 
            ?>
        <?php endif; ?>
    </script>
</body>

</html>
