<?php
session_start();
include_once ("Controlador/autenticacion.php");
include_once ("Controlador/ConexionBD.php");

if (isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = $_POST['usuario'];
    $clave = $_POST['clave'];


    $miConexion = new ConexionBD();
    $conexion = $miConexion->ObtenerConexion();


    $resultado = verificar_usuario_y_obtener_rol($usuario, $clave, $conexion);

    if ($resultado) {
        $_SESSION['usuario_id'] = $resultado['cedula'];
        $_SESSION['rol'] = $resultado['id_rol'];
        $id_rol = $resultado['id_rol'];


        switch ($id_rol) {
            case 1:
                header("Location: Cliente.php");
                break;
            case 2:
                header("Location: Repartidor.php");
                break;
            case 3:
                header("Location: Distribuidor.php");
                break;
            case 4:
                header("Location: Administrador.php");
                break;
            default:
                header("Location: index.php");
                break;
        }
        exit();
    } else {
        $error = 'Usuario o clave incorrectos';
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <link href="Bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .login-container {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-form {
            width: 100%;
            max-width: 400px;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            background-color: #fff;
        }
    </style>
</head>

<body class="bg-light">
    <div class="container login-container">
        <div class="login-form">
            <h2 class="text-center">Iniciar Sesión</h2>
            <?php if (isset($error)): ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            <form method="post" action="index.php">
                <div class="form-group">
                    <label for="usuario">Usuario</label>
                    <input type="text" id="usuario" name="usuario" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="clave">Clave</label>
                    <input type="password" id="clave" name="clave" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Entrar</button>
            </form>
            <div class="text-center mt-3">
                <a href="Vistas/Insert/usuario.php">Registrarse</a>
                <a href="Vistas/Insert/usuario.php">Registrarse</a>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>