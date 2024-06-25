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

        .invoice {
            background: #fff;
            padding: 20px;
            margin: 20px 0;
            border: 1px solid #ddd;
            page-break-after: always;
        }

        .invoice h2 {
            margin-top: 0;
        }

        .invoice table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .invoice table th,
        .invoice table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        .pagination {
            display: flex;
            justify-content: center;
            list-style: none;
            padding: 0;
        }

        .pagination li {
            margin: 0 5px;
        }

        .pagination a {
            text-decoration: none;
            color: #007bff;
        }

        .pagination a:hover {
            text-decoration: underline;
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
        <div id="facturas-container">
            <?php foreach ($facturas as $factura): ?>
                <div class="invoice">
                    <h2>Factura #<?php echo $factura['id_factura']; ?></h2>
                    <p><strong>Cédula Cliente:</strong> <?php echo $factura['cedula_cliente']; ?></p>
                    <p><strong>Nombre Cliente:</strong> <?php echo $factura['nombre_cliente']; ?></p>
                    <p><strong>ID Pedido:</strong> <?php echo $factura['id_pedido']; ?></p>
                    <p><strong>Importe Total:</strong> ₡<?php echo number_format($factura['importe_total'], 2); ?></p>
                    <p><strong>Subtotal:</strong> ₡<?php echo number_format($factura['subtotal'], 2); ?></p>
                    <p><strong>Monto Descuento:</strong> ₡<?php echo number_format($factura['monto_descuento'], 2); ?></p>
                    <p><strong>Impuestos:</strong> ₡<?php echo number_format($factura['impuestos'], 2); ?></p>
                    <p><strong>Monto Comisión:</strong> ₡<?php echo number_format($factura['monto_comision'], 2); ?></p>
                    <p><strong>Total de la Factura:</strong> ₡<?php echo number_format($factura['total_factura'], 2); ?></p>
                    <p><strong>Fecha de la Factura:</strong> <?php echo $factura['fecha_factura']; ?></p>
                </div>
            <?php endforeach; ?>
        </div>
        <ul class="pagination">
            <li><a href="#" id="prev">Anterior</a></li>
            <li><a href="#" id="next">Siguiente</a></li>
        </ul>
    </div>

    <!-- Bootstrap JS y dependencias -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
        $(document).ready(function () {
            var facturas = $('.invoice');
            var pageSize = 1;
            var currentPage = 1;

            function showPage(page) {
                facturas.hide();
                facturas.slice((page - 1) * pageSize, page * pageSize).show();
            }

            $('#prev').click(function (e) {
                e.preventDefault();
                if (currentPage > 1) {
                    currentPage--;
                    showPage(currentPage);
                }
            });

            $('#next').click(function (e) {
                e.preventDefault();
                if (currentPage < Math.ceil(facturas.length / pageSize)) {
                    currentPage++;
                    showPage(currentPage);
                }
            });

            showPage(currentPage);
        });
    </script>
</body>

</html>