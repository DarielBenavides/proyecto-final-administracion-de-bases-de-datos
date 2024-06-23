
<?php
include_once("../Controlador/ConexionBD.php");
$miConexion = new ConexionBD();
try {
    $conexion = $miConexion->ObtenerConexion();
    $totalRegistros = $conexion->query("SELECT COUNT(*) FROM obtener_distritos()")->fetchColumn();

    $registrosPorPagina = 15;
    $totalPaginas = ceil($totalRegistros / $registrosPorPagina);
    $paginaActual = isset($_GET['pagina']) ? (int) $_GET['pagina'] : 1;
    if ($paginaActual < 1) {
        $paginaActual = 1;
    } elseif ($paginaActual > $totalPaginas) {
        $paginaActual = $totalPaginas;
    }
    $offset = ($paginaActual - 1) * $registrosPorPagina;

    $stmt = $conexion->prepare("SELECT * FROM obtener_distritos() LIMIT :limit OFFSET :offset");
    $stmt->bindParam(':limit', $registrosPorPagina, PDO::PARAM_INT);
    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $distritos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error al ejecutar: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Distritos</title>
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
  
    <h2 class="display-4">Lista de distritos</h2>
    <div class="container">
        <table class="table table-sm">
            <tr>
                <th>ID Distrito</th>
                <th>Nombre Distrito</th>
                <th>ID Cantón</th>
                <th>ID Provincia</th>
                <th>ID País</th>
                <th>Descripción</th>
                <th>Acciones</th>
            </tr>
            <?php if (isset($distritos) && is_array($distritos)) : ?>
                <?php foreach ($distritos as $distrito) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($distrito['p_id_distrito']); ?></td>
                        <td><?php echo htmlspecialchars($distrito['p_nombre_distrito']); ?></td>
                        <td><?php echo htmlspecialchars($distrito['p_id_canton']); ?></td>
                        <td><?php echo htmlspecialchars($distrito['p_id_provincia']); ?></td>
                        <td><?php echo htmlspecialchars($distrito['p_id_pais']); ?></td>
                        <td><?php echo htmlspecialchars($distrito['p_descripcion']); ?></td>
                        <td>
                            <a href="../Vistas/Update/update_distritos.php?id_distrito=<?php echo urlencode($distrito['p_id_distrito']); ?>" class="btn btn-primary">Editar</a>
                            <a href="../Controlador/Delete/eliminar_distritos.php?id_distrito=<?php echo urlencode($distrito['p_id_distrito']); ?>" class="btn btn-danger" onclick="return confirm('¿Está seguro de que desea eliminar este distrito?\n\nID Distrito: <?php echo htmlspecialchars($distrito['p_id_distrito']); ?>\nNombre Distrito: <?php echo htmlspecialchars($distrito['p_nombre_distrito']); ?>\nID Cantón: <?php echo htmlspecialchars($distrito['p_id_canton']); ?>\nID Provincia: <?php echo htmlspecialchars($distrito['p_id_provincia']); ?>\nID País: <?php echo htmlspecialchars($distrito['p_id_pais']); ?>\nDescripción: <?php echo htmlspecialchars($distrito['p_descripcion']); ?>');">Eliminar</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <td colspan="7">
                            <a href="../Vistas/Insert/distritos.php" class="btn btn-primary">Ingresar nuevo</a>
                        </td>
                    </tr>
            <?php else : ?>
                <tr>
                    <td colspan="7">No se encontraron distritos.</td>
                </tr>
            <?php endif; ?>
        </table>
        <nav aria-label="Page navigation">
            <ul class="pagination">
                <?php
                $paginaInicio = max(1, $paginaActual - 1);
                $paginaFin = min($totalPaginas, $paginaActual + 1);
                if ($paginaActual > 1) {
                    echo '<li class="page-item"><a class="page-link" href="?pagina=' . ($paginaActual - 1) . '">Anterior</a></li>';
                }
                for ($i = $paginaInicio; $i <= $paginaFin; $i++) {
                    echo '<li class="page-item ' . ($i == $paginaActual ? 'active' : '') . '"><a class="page-link" href="?pagina=' . $i . '">' . $i . '</a></li>';
                }
                if ($paginaActual < $totalPaginas) {
                    echo '<li class="page-item"><a class="page-link" href="?pagina=' . ($paginaActual + 1) . '">Siguiente</a></li>';
                }
                ?>
            </ul>
        </nav>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="../Bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>