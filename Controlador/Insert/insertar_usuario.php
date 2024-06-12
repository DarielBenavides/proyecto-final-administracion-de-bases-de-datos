<?php
require '../../Controlador/ConexionBD.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $cedula = $_POST['cedula'];
    $id_rol = $_POST['id_rol'];
    $nombre_1 = $_POST['nombre_1'];
    $nombre_2 = $_POST['nombre_2'];
    $apellido_1 = $_POST['apellido_1'];
    $apellido_2 = $_POST['apellido_2'];

    $ConexionBD = new ConexionBD();
    $conexion = $ConexionBD->ObtenerConexion();

    try {
        $query = "CALL public.insertar_usuario(:cedula, :id_rol, :nombre_1, :nombre_2, :apellido_1, :apellido_2)";
        $stmt = $conexion->prepare($query);
        $stmt->bindParam(':cedula', $cedula, PDO::PARAM_STR);
        $stmt->bindParam(':id_rol', $id_rol, PDO::PARAM_INT);
        $stmt->bindParam(':nombre_1', $nombre_1, PDO::PARAM_STR);
        $stmt->bindParam(':nombre_2', $nombre_2, PDO::PARAM_STR);
        $stmt->bindParam(':apellido_1', $apellido_1, PDO::PARAM_STR);
        $stmt->bindParam(':apellido_2', $apellido_2, PDO::PARAM_STR);
        $stmt->execute();

        header('Location: ../../Vistas/VerUsuarios.php');
       
        exit;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>