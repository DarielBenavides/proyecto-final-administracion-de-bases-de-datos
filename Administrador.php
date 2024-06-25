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
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="restaurantesDropdown" role="button"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Restaurantes
                        </a>
                        <div class="dropdown-menu" aria-labelledby="restaurantesDropdown">
                            <a class="dropdown-item" href="Vistas/VerRestaurantes.php">Administración de la Infomación
                                De Restaurantes</a>
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="pedidosDropdown" role="button"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Pedidos
                        </a>
                        <div class="dropdown-menu" aria-labelledby="pedidosDropdown">
                            <a class="dropdown-item" href="Vistas/VerPedidos.php">Ver Pedidos</a>
                            <a class="dropdown-item" href="Vistas/VerPedidoCupon.php">Ver Cupones de los Pedidos</a>
                            <a class="dropdown-item" href="Vistas/VerPedidoPlato.php">Ver Platos de los Pedidos</a>
                            <a class="dropdown-item" href="Vistas/VerEstadoPedidoCliente.php">Ver Estado del Pedido</a>
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="usuariosDropdown" role="button"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Atencion a Clientes
                        </a>
                        <div class="dropdown-menu" aria-labelledby="usuariosDropdown">
                            <a class="dropdown-item" href="Vistas/VerUsuarios.php">Administración de la Infomación De
                                los Usuarios</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="AdministracionDropdown" role="button"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Administracion de información geográfica
                        </a>
                        <div class="dropdown-menu" aria-labelledby="AdministracionDropdown">
                            <a class="dropdown-item" href="Vistas/VerPaises.php">Administrar registros de paises</a>
                            <a class="dropdown-item" href="Vistas/VerProvincias.php">Administrar registros de
                                provincias</a>
                            <a class="dropdown-item" href="Vistas/VerCantones.php">Administrar registros de cantones</a>
                            <a class="dropdown-item" href="Vistas/VerDistritos.php">Administrar registros de
                                distritos</a>
                            <a class="dropdown-item" href="Vistas/VerBarrios.php">Administrar registros de barrios</a>
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="ControlDropdown" role="button"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Control
                        </a>
                        <div class="dropdown-menu" aria-labelledby="ControlDropdown">
                            <a class="dropdown-item" href="Vistas/VerAutenticacion.php">Ver Autenticación de los
                                Clientes</a>
                            <a class="dropdown-item" href="Vistas/Insert/rol.php">Ver el rol</a>
                            <a class="dropdown-item" href="Vistas/VerTiposCorreoElectronico.php">Administrar los Tipos
                                de
                                Correos de
                                Los Clientes</a>
                            <a class="dropdown-item" href="Vistas/VerTiposTelefono.php">Administrar los Tipos de
                                Telefonos de
                                Los Clientes</a>

                        </div>
                    </li>
                    <li class="nav-item">
                        <a href="Vistas/VerCupones.php" class="nav-link ">Cupones</a>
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
</body>

</html>