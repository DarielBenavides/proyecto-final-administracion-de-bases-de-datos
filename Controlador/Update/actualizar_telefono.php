<?php
require '../../Controlador/ConexionBD.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_telefono = $_POST['id_telefono'];
    $telefono = $_POST['telefono'];
    $descripcion = $_POST['descripcion'];
    $cedula = $_POST['cedula'];
    $ConexionBD = new ConexionBD();
    $conexion = $ConexionBD->ObtenerConexion();

    try {
        $query = "CALL public.actualizar_telefonos(:id_telefono, :telefono, :descripcion)";
        $stmt = $conexion->prepare($query);
        $stmt->bindParam(':id_telefono', $id_telefono, PDO::PARAM_INT);
        $stmt->bindParam(':telefono', $telefono, PDO::PARAM_STR);
        $stmt->bindParam(':descripcion', $descripcion, PDO::PARAM_STR);
        $stmt->execute();

        header('Location: ../../Vistas/VerTelefonos.php?cedula=' . $cedula);
        exit;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}