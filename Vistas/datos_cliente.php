<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit();
}

include_once("../Controlador/ConexionBD.php");
$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();

$cedula = $_SESSION['usuario_id'];
$cliente = [
    'p_cedula' => '',
    'p_id_rol' => '',
    'p_nombre_1' => '',
    'p_nombre_2' => '',
    'p_apellido_1' => '',
    'p_apellido_2' => ''
];
$direccion = [];
try {
    $stmtCliente = $conexion->prepare("SELECT * FROM obtener_usuarios_por_cedula(:cedula)");
    $stmtCliente->bindParam(':cedula', $cedula);
    $stmtCliente->execute();
    $resultado = $stmtCliente->fetch(PDO::FETCH_ASSOC);

    if ($resultado) {
        $cliente = $resultado;
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

$stmtTelefonos = $conexion->prepare("SELECT * FROM obtener_telefonos('$cedula')");
$stmtTelefonos->execute();
$telefonos = $stmtTelefonos->fetchAll(PDO::FETCH_ASSOC);

$stmtCorreos = $conexion->prepare("SELECT * FROM obtener_correos_electronicos('$cedula')");
$stmtCorreos->execute();
$correos = $stmtCorreos->fetchAll(PDO::FETCH_ASSOC);

$stmtDireccion = $conexion->prepare("SELECT * FROM obtener_direcciones_de_clientes('$cedula')");
$stmtDireccion->execute();
$resultadoDireccion = $stmtDireccion->fetch(PDO::FETCH_ASSOC);



?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Bootstrap/css/bootstrap.min.css">
    <title>Información del Cliente</title>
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
<?php if ($id_rol ==1) : ?>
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
                            <a class="dropdown-item" href="pedidos_cliente.php">Mis Pedidos</a>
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
                            <a class="dropdown-item" href="datos_cliente.php">Ver Mi Información</a>
                            <a class="dropdown-item" href="#">Editar Mi Información</a>
                        </div>
                    </li>
                    <li class="nav-item">
                    <span class="nav-link" id="horaActual"></span>
                </li>
                </ul>
            </div>
        </div>
    </nav>
    <?php endif; ?>
    <?php if ($id_rol ==3) : ?>
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="#">Mi Aplicación</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="pedidosDropdown" 
                        role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Pedidos
                        </a>
                        <div class="dropdown-menu" aria-labelledby="pedidosDropdown">
                            <a class="dropdown-item" href="#">Ver Pedidos Pendientes</a>
                            <a class="dropdown-item" href="#">Asignar Pedidos a un Repartidor</a>
                            <a class="dropdown-item" href="#">Ver Repartidores Disponibles</a>
                            <a class="dropdown-item" href="#">Historial De Pedidos</a>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <?php endif; ?>
    <?php if ($id_rol ==2) : ?>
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
                            <a class="dropdown-item" href="pedidos_cliente.php">Pedidos Completados</a>
                            <a class="dropdown-item" href="#">Aceptar Pedidos</a>
                            <a class="dropdown-item" href="#">Pedidos Rechazados</a>
                            <a class="dropdown-item" href="#">Pedido En Curso</a>
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="infoDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Mi Información
                        </a>
                        <div class="dropdown-menu" aria-labelledby="infoDropdown">
                            <a class="dropdown-item" href="#">Ver Mi Información</a>
                            <a class="dropdown-item" href="#">Editar Mi Información</a>
                        </div>
                    </li>
                </ul>
            </div>
            </div>
    </nav>
    <?php endif; ?>  
    <div class="container mt-5">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                Información del Cliente
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h5 class="card-title">Datos Personales</h5>
                        <form id="clienteForm" method="post">
                            <div class="form-group">
                                <label for="cedula">Cédula</label>
                                <input type="text" class="form-control form-control-sm" id="cedula" value="<?php echo htmlspecialchars($cliente['p_cedula']); ?>" readonly>
                            </div>
                            <div class="form-group">
                                <label for="nombre1">Primer Nombre</label>
                                <input type="text" class="form-control form-control-sm" id="nombre1" value="<?php echo htmlspecialchars($cliente['p_nombre_1']); ?>">
                            </div>
                            <div class="form-group">
                                <label for="nombre2">Segundo Nombre</label>
                                <input type="text" class="form-control form-control-sm" id="nombre2" value="<?php echo htmlspecialchars($cliente['p_nombre_2']); ?>">
                            </div>
                            <div class="form-group">
                                <label for="apellido1">Primer Apellido</label>
                                <input type="text" class="form-control form-control-sm" id="apellido1" value="<?php echo htmlspecialchars($cliente['p_apellido_1']); ?>">
                            </div>
                            <div class="form-group">
                                <label for="apellido2">Segundo Apellido</label>
                                <input type="text" class="form-control form-control-sm" id="apellido2" value="<?php echo htmlspecialchars($cliente['p_apellido_2']); ?>">
                            </div>
                            <div class="form-group">
                                <label for="id_rol" hidden>ID Rol</label>
                                <input type="text" class="form-control form-control-sm" id="id_rol" value="<?php echo htmlspecialchars($cliente['p_id_rol']); ?>" hidden>
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm">Guardar Cambios (falta esto de aca)</button>
                        </form>
                    </div>
                    <div class="col-md-6">
                        <h5 class="card-title">Información de Contacto</h5>
                        <table class="table table-striped table-sm">
                            <tbody>
                                <tr>
                                    <td>
                                        <h6>Dirección</h6>
                                        <?php if (!empty($resultadoDireccion)) : ?>
                                            <table class="table table-sm">
                                                <tbody>
                                                    <tr>
                                                        <td>País:</td>
                                                        <td> <?php echo isset($resultadoDireccion['p_id_pais']) ? htmlspecialchars($resultadoDireccion['p_id_pais']) : ''; ?> </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Provincia:</td>
                                                        <td><?php echo isset($resultadoDireccion['p_id_pais']) ? htmlspecialchars($resultadoDireccion['p_id_provincia']) : ''; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Cantón:</td>
                                                        <td> <?php echo isset($resultadoDireccion['p_id_pais']) ? htmlspecialchars($resultadoDireccion['p_id_canton']) : ''; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Distrito:</td>
                                                        <td><?php echo isset($resultadoDireccion['p_id_pais']) ? htmlspecialchars($resultadoDireccion['p_id_distrito']) : ''; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Barrio:</td>
                                                        <td><?php echo isset($resultadoDireccion['p_id_pais']) ? htmlspecialchars($resultadoDireccion['p_id_barrio']) : ''; ?></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        <?php else : ?>
                                            <p>No se encontraron datos de dirección.</p>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <h6>Teléfonos</h6>
                                        <?php if (!empty($telefonos)) : ?>
                                            <table class="table table-sm">
                                                <tbody>
                                                    <tr>
                                                        <td hidden>ID Teléfono</td>
                                                        <td>Teléfono</td>
                                                        <td>Descripción</td>
                                                        <td>Tipo Teléfono</td>
                                                    </tr>
                                                    <?php foreach ($telefonos as $telefono) : ?>
                                                        <tr>
                                                            <td hidden><?php echo htmlspecialchars($telefono['p_id_telefono']); ?></td>
                                                            <td><?php echo htmlspecialchars($telefono['p_telefono']); ?></td>
                                                            <td><?php echo htmlspecialchars($telefono['p_descripcion']); ?></td>
                                                            <td><?php echo htmlspecialchars($telefono['p_id_tipo_telefono']); ?></td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        <?php else : ?>
                                            <p>No se encontraron telefonos registrados.</p>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <h6>Correos Electrónicos</h6>
                                        <?php if (!empty($correos)) : ?>
                                            <table class="table table-sm">
                                                <tbody>
                                                    <tr>
                                                        <td hidden>ID Correo</td>
                                                        <td>Correo Electrónico</td>
                                                        <td>Tipo Correo</td>
                                                        <td>Descripción</td>
                                                    </tr>
                                                    <?php foreach ($correos as $correo) : ?>
                                                        <tr>
                                                            <td hidden><?php echo htmlspecialchars($correo['p_id_correo_electronico']); ?></td>
                                                            <td><?php echo htmlspecialchars($correo['p_correo_electronico']); ?></td>
                                                            <td><?php echo htmlspecialchars($correo['p_id_tipo_correo']); ?></td>
                                                            <td><?php echo htmlspecialchars($correo['p_descripcion']); ?></td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        <?php else : ?>
                                            <p>No se encontraron correos electronicos registrados.</p>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS y dependencias -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="Bootstrap/js/bootstrap.min.js"></script>
</body>

</html>