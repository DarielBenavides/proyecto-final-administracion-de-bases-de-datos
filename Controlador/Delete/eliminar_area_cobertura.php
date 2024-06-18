<?php
require_once ('../../Controlador/ConexionBD.php');

$id_area_cobertura = isset($_GET['id_area_cobertura']) ? $_GET['id_area_cobertura'] : '';

if (!$id_area_cobertura) {
    die('ID de área no proporcionado.');
}

$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();

try {
    $query = "CALL public.eliminar_area_cobertura_restaurante(:id_area_cobertura)";
    $stmt = $conexion->prepare($query);
    $stmt->bindParam(':id_area_cobertura', $id_area_cobertura, PDO::PARAM_INT);
    $stmt->execute();

    header('Location: ../../Vistas/VerAreaCobertura.php');
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
