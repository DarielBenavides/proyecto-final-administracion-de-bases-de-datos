<?php
require '../../Controlador/ConexionBD.php';

$id_provincia = isset($_GET['id_provincia']) ? $_GET['id_provincia'] : '';

if (!$id_provincia) {
    die('ID de provincia no proporcionado.');
}

$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();

try {
    $query = "CALL public.eliminar_provincias(:id_provincia)";
    $stmt = $conexion->prepare($query);
    $stmt->bindParam(':id_provincia', $id_provincia, PDO::PARAM_INT);
    $stmt->execute();

    header('Location: ../../Vistas/VerProvincias.php');
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}