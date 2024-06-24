<?php
require '../../Controlador/ConexionBD.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    var_dump($_POST);
    $cedula = $_POST['ced'];
    $nombre_1 = $_POST['nombre1'];
    $nombre_2 = $_POST['nombre2'];
    $apellido_1 = $_POST['apellido1'];
    $apellido_2 = $_POST['apellido2'];

    $ConexionBD = new ConexionBD();
    $conexion = $ConexionBD->ObtenerConexion();

    try {
        $query = "CALL public.actualizar_usuario(:cedula, :nombre_1, :nombre_2, :apellido_1, :apellido_2)";
        $stmt = $conexion->prepare($query);
        $stmt->bindParam(':cedula', $cedula, PDO::PARAM_STR);
        $stmt->bindParam(':nombre_1', $nombre_1, PDO::PARAM_STR);
        $stmt->bindParam(':nombre_2', $nombre_2, PDO::PARAM_STR);
        $stmt->bindParam(':apellido_1', $apellido_1, PDO::PARAM_STR);
        $stmt->bindParam(':apellido_2', $apellido_2, PDO::PARAM_STR);
        $stmt->execute();
       
        header('Location: ../../Vistas/datos_usuario.php');
        exit;
    } catch (PDOException $e) {
        $_SESSION['error'] = "Error al actualizar los datos personales: " . $e->getMessage();
        echo "Error: " . $e->getMessage();
    }
}
?>
