<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="Bootstrap/css/bootstrap.min.css">
  <title>Menú Desplegable</title>
  <style>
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
              <a class="dropdown-item" href="#">Ver Pedidos</a>
              <a class="dropdown-item" href="#">Crear Pedido</a>
              <a class="dropdown-item" href="#">Editar Pedido</a>
              <a class="dropdown-item" href="#">Eliminar Pedido</a>
            </div>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="areaCoberturaDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              Área de Cobertura
            </a>
            <div class="dropdown-menu" aria-labelledby="areaCoberturaDropdown">
              <a class="dropdown-item" href="#">Ver Área De Cobertura</a>
              <a class="dropdown-item" href="#">Crear Área De Cobertura</a>
              <a class="dropdown-item" href="#">Editar Área De Cobertura</a>
              <a class="dropdown-item" href="#">Eliminar Área De Cobertura</a>
            </div>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="platosDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              Platos
            </a>
            <div class="dropdown-menu" aria-labelledby="platosDropdown">
              <a class="dropdown-item" href="#">Ver Platos</a>
              <a class="dropdown-item" href="#">Crear Plato</a>
              <a class="dropdown-item" href="#">Editar Plato</a>
              <a class="dropdown-item" href="#">Eliminar Plato</a>
            </div>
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