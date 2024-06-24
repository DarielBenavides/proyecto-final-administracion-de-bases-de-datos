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
$pedidos = [];


$stmtPedidos = $conexion->prepare("SELECT * FROM vista_pedidos_completa WHERE cedula = :cedula");
$stmtPedidos->bindParam(':cedula', $cedula);
$stmtPedidos->execute();
$pedidos = $stmtPedidos->fetchAll(PDO::FETCH_ASSOC);

function safe_htmlspecialchars($data)
{
    return htmlspecialchars($data ?? 'N/A');
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Bootstrap/css/bootstrap.min.css">
    <title>Pedidos del Cliente</title>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-custom">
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
    <div class="container mt-5">
        <div class="card mb-4">
            <div class="card-header bg-warning text-dark">
                Pedidos Próximos a Vencer
            </div>
            <div class="card-body" id="pedidos-vencer">
                <p>Cargando pedidos...</p>
            </div>
        </div>
        <div class="card mb-4">
            <div class="card-header bg-danger text-white">
                Pedidos Vencidos
            </div>
            <div class="card-body" id="pedidos-vencidos">
                <p>Cargando pedidos...</p>
            </div>
        </div>
        <div class="card">
            <div class="card-header bg-primary text-white">
                Pedidos del Cliente
            </div>
            <div class="card-body">
                <table class="table table-sm table-striped">
                    <thead>
                        <tr>
                            <th scope="col">ID Pedido</th>
                            <th scope="col">Fecha Pedido</th>
                            <th scope="col">Fecha Entrega</th>
                            <th scope="col">Importe Total</th>
                            <th scope="col">Estado</th>
                            <th scope="col">Cupon Descripción</th>
                            <th scope="col">Unidades</th>
                            <th scope="col">Precio Unidad</th>
                            <th scope="col">Plato</th>
                            <th scope="col">Descripción Plato</th>
                            <th scope="col">Precio</th>
                            <th scope="col">Comisión</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pedidos as $pedido): ?>
                            <tr>
                                <td><?php echo safe_htmlspecialchars($pedido['id_pedido']); ?></td>
                                <td><?php echo safe_htmlspecialchars($pedido['fecha_pedido']); ?></td>
                                <td><?php echo safe_htmlspecialchars($pedido['fecha_entrega']); ?></td>
                                <?php if ($pedido['importe_total'] == 0): ?>
                                    <td>El importe se calcula al entregar el pedido.</td>
                                <?php endif; ?>
                                <td><?php echo safe_htmlspecialchars($pedido['importe_total']); ?></td>
                                <td><?php echo safe_htmlspecialchars($pedido['estado_pedido_cliente']); ?></td>
                                <td><?php echo safe_htmlspecialchars($pedido['descripcion_cupon']); ?></td>
                                <td><?php echo safe_htmlspecialchars($pedido['unidades']); ?></td>
                                <td><?php echo safe_htmlspecialchars($pedido['precio_unidad']); ?></td>
                                <td><?php echo safe_htmlspecialchars($pedido['nombre_plato']); ?></td>
                                <td><?php echo safe_htmlspecialchars($pedido['descripcion_plato']); ?></td>
                                <td><?php echo safe_htmlspecialchars($pedido['precio_plato']); ?></td>
                                <td><?php echo safe_htmlspecialchars($pedido['comision_plato']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        function fetchPedidos() {
            fetch('fetch_pedidos.php')
                .then(response => response.json())
                .then(data => {
                    const pedidosVencerDiv = document.getElementById('pedidos-vencer');
                    const pedidosVencidosDiv = document.getElementById('pedidos-vencidos');

                    // Mostrar pedidos próximos a vencer
                    if (data.proximos.length > 0) {
                        let proximosHtml = '<ul>';
                        data.proximos.forEach(pedido => {
                            proximosHtml += < li > Pedido ID: $ {
                                pedido.id_pedido
                            } - Fecha de Entrega: $ {
                                    pedido.fecha_entrega
                                } < /li>;
                    });
                                proximosHtml += '</ul>';
                            pedidosVencerDiv.innerHTML = proximosHtml;
                        } else {
                            pedidosVencerDiv.innerHTML = '<p>No hay pedidos próximos a vencer.</p>';
                        }

                // Mostrar pedidos vencidos
                if (data.vencidos.length > 0) {
                            let vencidosHtml = '<ul>';
                            data.vencidos.forEach(pedido => {
                                vencidosHtml += < li > Pedido ID: $ {
                                    pedido.id_pedido
                                } - Fecha de Entrega: $ {
                                        pedido.fecha_entrega
                                    } < /li>;
                    });
                                    vencidosHtml += '</ul>';
                                pedidosVencidosDiv.innerHTML = vencidosHtml;
                            } else {
                                pedidosVencidosDiv.innerHTML = '<p>No hay pedidos vencidos.</p>';
                            }
            })
                .catch(error => {
                    console.error('Error al obtener los pedidos:', error);
                    const pedidosVencerDiv = document.getElementById('pedidos-vencer');
                    const pedidosVencidosDiv = document.getElementById('pedidos-vencidos');
                    pedidosVencerDiv.innerHTML = '<p>Error al cargar los pedidos.</p>';
                    pedidosVencidosDiv.innerHTML = '<p>Error al cargar los pedidos.</p>';
                });
        }

        setInterval(fetchPedidos, 5000);
        fetchPedidos();
    </script>
</body>

</html>