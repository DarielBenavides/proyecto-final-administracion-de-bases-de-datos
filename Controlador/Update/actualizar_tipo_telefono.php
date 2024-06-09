<?php
require '../../Controlador/ConexionBD.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {


    $id_tipo_telefono = $_POST['id_tipo_telefono'];
    $tipo = $_POST['tipo'];
    $descripcion = $_POST['descripcion'];

    $ConexionBD = new ConexionBD();
    $conexion = $ConexionBD->ObtenerConexion();

    try {
        $query = "CALL public.actualizar_tipos_telefono(:id_tipo_telefono, :tipo, :descripcion)";
        $stmt = $conexion->prepare($query);
        $stmt->bindParam(':id_tipo_telefono', $id_tipo_telefono, PDO::PARAM_INT);
        $stmt->bindParam(':tipo', $tipo, PDO::PARAM_STR);
        $stmt->bindParam(':descripcion', $descripcion, PDO::PARAM_STR);
        $stmt->execute();

        header('Location: ../../Vistas/VerTiposTelefonos.php');
        exit;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
