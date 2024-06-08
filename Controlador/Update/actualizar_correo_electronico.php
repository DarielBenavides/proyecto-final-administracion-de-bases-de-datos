<?php
require '../../Controlador/ConexionBD.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {


    $id_correo = $_POST['id_correo_electronico'];
    $correo_electronico = $_POST['correo_electronico'];
    $descripcion = $_POST['descripcion'];


    $ConexionBD = new ConexionBD();
    $conexion = $ConexionBD->ObtenerConexion();

    try {
        $query = "CALL public.actualizar_correo_electronico(:id_correo, :descripcion,   :correo_electronico )";
        $stmt = $conexion->prepare($query);
        $stmt->bindParam(':id_correo', $id_correo, PDO::PARAM_INT);
        $stmt->bindParam(':correo_electronico', $correo_electronico, PDO::PARAM_STR);
        $stmt->bindParam(':descripcion', $descripcion, PDO::PARAM_STR);
        $stmt->execute();

        header('Location: ../../Vistas/VerUsuarios.php');
        exit;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
