<?php
session_start();
require '../../Controlador/ConexionBD.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {


    $cedula = $_POST['cedula'];
    $telefono = $_POST['telefono'];
    $descripcion = $_POST['descripcion'];
    $tipo = $_POST['tipo'];
    $id_tipo_telefono = 0;

    if ($tipo == "Trabajo") {
        $id_tipo_telefono = 1;
    } else if ($tipo == "Personal") {
        $id_tipo_telefono = 2;
    } else {//"Informal"
        $id_tipo_telefono = 3;
    }

    $ConexionBD = new ConexionBD();
    $conexion = $ConexionBD->ObtenerConexion();

    try {
        $query = "CALL public.insertar_telefono( :cedula, :telefono, :descripcion, :id_tipo_telefono)";
        $stmt = $conexion->prepare($query);

        $stmt->bindParam(':cedula', $cedula, PDO::PARAM_STR);
        $stmt->bindParam(':telefono', $telefono, PDO::PARAM_STR);
        $stmt->bindParam(':descripcion', $descripcion, PDO::PARAM_STR);
        $stmt->bindParam(':id_tipo_telefono', $id_tipo_telefono, PDO::PARAM_INT);
        $stmt->execute();


        if ($_SESSION['rol'] == 1 || $_SESSION['rol'] == 2 || $_SESSION['rol'] == 3) {
            header('Location: ../../Vistas/datos_usuario.php');
        } else if ($_SESSION['rol'] == 4) { // rol de administrador
            header('Location: ../../Vistas/VerTelefonos.php?cedula=' . $cedula);
        }
        exit;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>