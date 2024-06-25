<?php
session_start();
require '../../Controlador/ConexionBD.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cedula = $_POST['cedula'];
    $correo_electronico = $_POST['correo_electronico'];
    $tipo = $_POST['tipo'];
    $descripcion = $_POST['descripcion'];
    $id_tipo_correo = 0;

    if ($tipo == "Trabajo") {
        $id_tipo_correo = 1;
    } else if ($tipo == "Personal") {
        $id_tipo_correo = 2;
    } else {//"Informal"
        $id_tipo_correo = 3;
    }
    $ConexionBD = new ConexionBD();
    $conexion = $ConexionBD->ObtenerConexion();

    try {
        $query = "CALL public.insertar_correo_electronico(:cedula, :correo_electronico, :id_tipo_correo, :descripcion)";
        $stmt = $conexion->prepare($query);
        $stmt->bindParam(':cedula', $cedula, PDO::PARAM_STR);
        $stmt->bindParam(':correo_electronico', $correo_electronico, PDO::PARAM_STR);
        $stmt->bindParam(':id_tipo_correo', $id_tipo_correo, PDO::PARAM_INT);
        $stmt->bindParam(':descripcion', $descripcion, PDO::PARAM_STR);
        $stmt->execute();

        if ($_SESSION['rol'] == 1 || $_SESSION['rol'] == 2 || $_SESSION['rol'] == 3) {
            header('Location: ../../Vistas/datos_usuario.php');
        } else if ($_SESSION['rol'] == 4) { // rol de administrador
            header('Location: ../../Vistas/VerCorreosDeCliente.php?cedula=' . $cedula);
        }

        exit;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>