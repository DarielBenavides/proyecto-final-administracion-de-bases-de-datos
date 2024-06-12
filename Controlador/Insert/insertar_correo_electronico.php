<?php
require '../../Controlador/ConexionBD.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cedula = $_POST['cedula'];
    $correo_electronico = $_POST['correo_electronico'];
    $id_tipo_correo = $_POST['id_tipo_correo'];
    $descripcion = $_POST['descripcion'];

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

        header('Location: ../../Vistas/VerCorreosDeCliente.php');
        exit;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>