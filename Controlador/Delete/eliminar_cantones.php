<?php
require '../../Controlador/ConexionBD.php';

$id_canton = isset($_GET['id_canton']) ? $_GET['id_canton'] : '';

if (!$id_canton) {
    die('ID de cantón no proporcionado.');
}

$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();

try {
    $query = "CALL public.eliminar_cantones(:id_canton)";
    $stmt = $conexion->prepare($query);
    $stmt->bindParam(':id_canton', $id_canton, PDO::PARAM_INT);
    $stmt->execute();

    header('Location: ../../Vistas/VerCantones.php');
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}