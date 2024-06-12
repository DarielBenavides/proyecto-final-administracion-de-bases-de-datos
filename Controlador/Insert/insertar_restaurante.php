<?php
require '../../Controlador/ConexionBD.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_restaurante = $_POST['id_restaurante'];
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];

    $ConexionBD = new ConexionBD();
    $conexion = $ConexionBD->ObtenerConexion();

    try {
        $query = "CALL public.insertar_restaurante(:id_restaurante, :nombre, :descripcion)";
        $stmt = $conexion->prepare($query);
        $stmt->bindParam(':id_restaurante', $id_restaurante, PDO::PARAM_INT);
        $stmt->bindParam(':nombre', $nombre, PDO::PARAM_STR);
        $stmt->bindParam(':descripcion', $descripcion, PDO::PARAM_STR);
        $stmt->execute();

        header('Location: ../../Vistas/VerRestaurantes.php');
       
        exit;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>