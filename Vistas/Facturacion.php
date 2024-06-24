<?php
session_start();
include_once ("../Controlador/ConexionBD.php");

if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php"); // Redirige a la página de inicio de sesión si el usuario no está logueado
    exit();
}

$miConexionBD = new ConexionBD();

try {
    $conexion = $miConexionBD->ObtenerConexion();
    $cedula_cliente = $_SESSION['usuario_id'];
    $query = "SELECT f.id_factura, f.cedula_cliente, f.nombre_cliente, f.id_pedido, f.importe_total, f.subtotal, f.monto_descuento, f.impuestos, f.monto_comision, f.total_factura, f.fecha_factura
              FROM public.factura f
              INNER JOIN public.pedido p ON f.id_pedido = p.id_pedido
              WHERE f.cedula_cliente = :cedula_cliente";
    $stmt = $conexion->prepare($query);
    $stmt->bindParam(':cedula_cliente', $cedula_cliente);
    $stmt->execute();
    $facturas = $stmt->fetchAll(PDO::FETCH_ASSOC);


    $conexion->query("SELECT public.actualizar_facturas_para_cliente('$cedula_cliente');");
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ver Facturas</title>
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
        <h2>Facturas Registradas</h2>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID Factura</th>
                    <th>Cédula Cliente</th>
                    <th>Nombre Cliente</th>
                    <th>ID Pedido</th>
                    <th>Importe Total</th>
                    <th>Subtotal</th>
                    <th>Monto Descuento</th>
                    <th>Impuestos</th>
                    <th>Monto Comisión</th>
                    <th>Total de la Factura</th>
                    <th>Fecha de la Factura</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($facturas as $factura): ?>
                    <tr>
                        <td><?php echo $factura['id_factura']; ?></td>
                        <td><?php echo $factura['cedula_cliente']; ?></td>
                        <td><?php echo $factura['nombre_cliente']; ?></td>
                        <td><?php echo $factura['id_pedido']; ?></td>
                        <td><?php echo $factura['importe_total']; ?></td>
                        <td><?php echo $factura['subtotal']; ?></td>
                        <td><?php echo $factura['monto_descuento']; ?></td>
                        <td><?php echo $factura['impuestos']; ?></td>
                        <td><?php echo $factura['monto_comision']; ?></td>
                        <td><?php echo $factura['total_factura']; ?></td>
                        <td><?php echo $factura['fecha_factura']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>

</html>