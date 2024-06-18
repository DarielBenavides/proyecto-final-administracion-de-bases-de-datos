<?php
require '../../Controlador/ConexionBD.php';

$id_horario = isset($_GET['id_horario']) ? $_GET['id_horario'] : '';

if (!$id_horario) {
    die('ID de horario no proporcionado.');
}

$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();

try {
    $query = "CALL public.eliminar_horario(:id_horario)";
    $stmt = $conexion->prepare($query);
    $stmt->bindParam(':id_horario', $id_horario, PDO::PARAM_INT);
    $stmt->execute();

    header('Location: ../../Vistas/VerHorarios.php');
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
