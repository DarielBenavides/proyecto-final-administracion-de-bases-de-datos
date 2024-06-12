<?php
require '../../Controlador/ConexionBD.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  
    $cedula = $_POST['cedula'];
    $telefono = $_POST['telefono'];
    $descripcion = $_POST['descripcion'];
    $id_tipo_telefono = $_POST['id_tipo_telefono'];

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

        header('Location: ../../Vistas/VerTelefonos.php');
       
        exit;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>