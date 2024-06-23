<?php
include_once ("../Controlador/ConexionBD.php");

$cedula = isset($_GET['cedula']) ? $_GET['cedula'] : '';

$miConexion = new ConexionBD();
try {
    $conexion = $miConexion->ObtenerConexion();
    $stmt = $conexion->query("SELECT * FROM obtener_telefonos('$cedula')");
    $telefonos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error al ejecutar: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Telefonos</title>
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
      <a class="navbar-brand" href="#">Mi Aplicación</a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="restaurantesDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              Restaurantes
            </a>
            <div class="dropdown-menu" aria-labelledby="restaurantesDropdown">
              <a class="dropdown-item" href="VerRestaurantes.php">Administración de la Infomación De Restaurantes</a>
            </div>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="pedidosDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              Pedidos
            </a>
            <div class="dropdown-menu" aria-labelledby="pedidosDropdown">
              <a class="dropdown-item" href="VerPedidos.php">Administración de la Infomación De los Pedidos</a>
            </div>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="usuariosDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              Usuarios
            </a>
            <div class="dropdown-menu" aria-labelledby="usuariosDropdown">
              <a class="dropdown-item" href="VerUsuarios.php">Administración de la Infomación De los Usuarios</a>
            </div>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="atencionClienteDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              Atención al Cliente
            </a>
            <div class="dropdown-menu" aria-labelledby="atencionClienteDropdown">
            <a class="dropdown-item" href="VerDireccionesDeClientes.php">Administrar Direcciones de Los Clientes</a>
            <a class="dropdown-item" href="VerTelefonos.php">Administrar Telefonos de Los Clientes</a>
            <a class="dropdown-item" href="VerTiposTelefono.php">Administrar los Tipos de Telefonos de Los Clientes</a>
            <a class="dropdown-item" href="VerCorreosDeCliente.php">Administrar Correos  de Los Clientes</a>
            <a class="dropdown-item" href="VerTiposCorreoElectronico.php">Administrar los tipos de Correo de Los Clientes</a>
            </div>
          </li>
        </ul>
      </div>
    </div>
  </nav>
  
<body>
    <h2 class="display-4">Lista de Teléfonos</h2>
    <div class="container">
        <table class="table table-sm">
            <tr>
                <th>ID Teléfono</th>
                <th>Cédula</th>
                <th>Teléfono</th>
                <th>Descripción</th>
                <th>ID Tipo Teléfono</th>
            </tr>
            <?php if (isset($telefonos) && is_array($telefonos)): ?>
                <?php foreach ($telefonos as $telefono): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($telefono['p_id_telefono']); ?></td>
                        <td><?php echo htmlspecialchars($telefono['p_cedula']); ?></td>
                        <td><?php echo htmlspecialchars($telefono['p_telefono']); ?></td>
                        <td><?php echo htmlspecialchars($telefono['p_descripcion']); ?></td>
                        <td><?php echo htmlspecialchars($telefono['p_id_tipo_telefono']); ?></td>
                        <td>
                            <a href="../Vistas/Update/update_telefono.php?id_telefono=<?php echo urlencode($telefono['p_id_telefono']); ?>"
                                class="btn btn-primary">Editar</a>
                            <a href="../Controlador/Delete/eliminar_telefono.php?id_telefono=<?php echo urlencode($telefono['p_id_telefono']); ?>"
                                class="btn btn-danger"
                                onclick="return confirm('¿Está seguro de que desea eliminar este teléfono?\n\nID Teléfono: <?php echo htmlspecialchars($telefono['p_id_telefono']); ?>\nCédula: <?php echo htmlspecialchars($telefono['p_cedula']); ?>\nTeléfono: <?php echo htmlspecialchars(addslashes($telefono['p_telefono'])); ?>\nDescripción: <?php echo htmlspecialchars(addslashes($telefono['p_descripcion'])); ?>');">Eliminar</a>

                        </td>
                    </tr>
                <?php endforeach; ?>
                <td colspan="7">
                    <a href="../Vistas/Insert/telefonos.php" class="btn btn-primary">Ingresar nuevo</a>
                </td>
                </tr>
            <?php else: ?>
                <tr>
                    <td colspan="5">No se encontraron teléfonos.</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</body>

</html>