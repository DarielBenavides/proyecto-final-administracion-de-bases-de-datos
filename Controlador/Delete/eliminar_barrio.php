<?php
require '../../Controlador/ConexionBD.php';

$id_barrio = isset($_GET['id_barrio']) ? $_GET['id_barrio'] : '';

if (!$id_barrio) {
    die('ID de barrio no proporcionado.');
}

$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();

try {
    $query = "CALL public.eliminar_barrios(:id_barrio)";
    $stmt = $conexion->prepare($query);
    $stmt->bindParam(':id_barrio', $id_barrio, PDO::PARAM_INT);
    $stmt->execute();

    header('Location: ../../Vistas/VerBarrios.php');
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}