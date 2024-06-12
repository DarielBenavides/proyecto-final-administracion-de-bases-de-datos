<?php
require '../../Controlador/ConexionBD.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_horario = $_POST['id_horario'];
    $descripcion = $_POST['descripcion'];
    $horario = $_POST['horario'];
    $id_restaurante = $_POST['id_restaurante'];

    $ConexionBD = new ConexionBD();
    $conexion = $ConexionBD->ObtenerConexion();

    try {
        $query = "CALL public.insertar_horario(:id_horario, :descripcion, :horario, :id_restaurante)";
        $stmt = $conexion->prepare($query);
        $stmt->bindParam(':id_horario', $id_horario, PDO::PARAM_INT);
        $stmt->bindParam(':descripcion', $descripcion, PDO::PARAM_STR);
        $stmt->bindParam(':horario', $horario, PDO::PARAM_STR);
        $stmt->bindParam(':id_restaurante', $id_restaurante, PDO::PARAM_INT);
        $stmt->execute();

        header('Location: ../../Vistas/VerHorarios.php');
        
        exit;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>