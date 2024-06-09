<?php
require '../../Controlador/ConexionBD.php';

$id_restaurante = isset($_GET['id_restaurante']) ? $_GET['id_restaurante'] : '';

if (!$id_restaurante) {
    die('ID de restaurante no proporcionado.');
}

$ConexionBD = new ConexionBD();
$conexion = $ConexionBD->ObtenerConexion();

try {
    $query = "CALL public.eliminar_restaurante(:id_restaurante)";
    $stmt = $conexion->prepare($query);
    $stmt->bindParam(':id_restaurante', $id_restaurante, PDO::PARAM_INT);
    $stmt->execute();

    header('Location: ../../Vistas/VerRestaurantes.php');
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}