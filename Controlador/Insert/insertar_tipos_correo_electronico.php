<?php
require '../../Controlador/ConexionBD.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email_type_form'])) {

    $id_tipos = $_POST['id_tipos'];
    $tipo = $_POST['tipo'];
    $descripcion = $_POST['descripcion'];

    $ConexionBD = new ConexionBD();
    $conexion = $ConexionBD->ObtenerConexion();

    try {
        $query = "CALL public.insertar_tipo_correo_electronico(:id_tipos, :tipo, :descripcion)";
        $stmt = $conexion->prepare($query);
        $stmt->bindParam(':id_tipos', $id_tipos, PDO::PARAM_INT);
        $stmt->bindParam(':tipo', $tipo, PDO::PARAM_STR);
        $stmt->bindParam(':descripcion', $descripcion, PDO::PARAM_STR);
        $stmt->execute();

        header('Location: ../../Vistas/VerTiposCorreoElectronico.php');
        
        exit;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>