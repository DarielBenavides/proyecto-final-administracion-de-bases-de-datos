<?php
require '../../Controlador/ConexionBD.php';

$id_distrito = isset($_GET['id_distrito']) ? $_GET['id_distrito'] : '';

if (!$id_distrito) {
    die('ID de distrito no proporcionado.');
}

$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();

try {
    $query = "CALL public.eliminar_distrito(:id_distrito)";
    $stmt = $conexion->prepare($query);
    $stmt->bindParam(':id_distrito', $id_distrito, PDO::PARAM_INT);
    $stmt->execute();

    header('Location: ../../Vistas/VerDistritos.php');
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}