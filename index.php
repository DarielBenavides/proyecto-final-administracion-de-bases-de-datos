<!DOCTYPE html>
<html lang="en">
<link rel="stylesheet" href="Bootstrap/css/bootstrap.min.css">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

</head>
<header>
    <nav class="navbar navbar-expand-sm navbar-toggleable-sm navbar-light bg-white border-bottom box-shadow mb-3">
        <div class="container-fluid">
            <a class="navbar-brand">Pedidos</a>
            <div class="navbar-collapse collapse d-sm-inline-flex justify-content-between">
                <ul class="navbar-nav flex-grow-1">
                    <li class="nav-item">
                        <a class="nav-link text-dark">Home</a>
                    </li>
                    <li class="nav-item">
                        <a href="Vistas/VerUsuarios.php" class="nav-link text-dark">Ver clientes</a>
                    </li>
                    <li class="nav-item">
                        <a href="Vistas/VerAutenticacion.php" class="nav-link text-dark">Ver autenticacion</a>
                    </li>
                    <li class="nav-item">
                        <a href="Vistas/VerBarrios.php" class="nav-link text-dark">Ver Barrios</a>
                    </li>
                    <li class="nav-item">
                        <a href="Vistas/VerCantones.php" class="nav-link text-dark">Ver Cantones</a>
                    </li>
                    <li class="nav-item">
                        <a href="Vistas/VerCategorias.php" class="nav-link text-dark">Ver Categorias</a>
                    </li>
                    <li class="nav-item">
                        <a href="Vistas/VerRestaurantes.php" class="nav-link text-dark">Ver Restaurantes</a>
                    </li>
                    <li class="nav-item">
                        <a href="Vistas/VerCupones.php" class="nav-link text-dark">Ver cupones</a>
                    </li>
                    <li class="nav-item">
                        <a href="Vistas/VerDistritos.php" class="nav-link text-dark">Ver Distritos</a>
                    </li>
                    <li class="nav-item">
                        <a href="Vistas/VerEstadoPedidoCliente.php" class="nav-link text-dark">Ver Estado Pedido Cliente</a>
                    </li>
                    <li class="nav-item">
                        <a href="Vistas/VerAreaCobertura.php" class="nav-link text-dark">Ver Area Cobertura</a>
                    </li>
                    <li class="nav-item">
                        <a href="Controlador/cerrar_sesion.php" class="nav-link text-dark">Cerrar sesión</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>

<body>
    <?php include_once("Controlador/ConexionBD.php");
    $miConexion = new ConexionBD();
    $miConexion->ObtenerConexion();

    ?>
</body>

</html>