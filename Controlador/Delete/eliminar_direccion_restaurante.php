<?php
require '../../Controlador/ConexionBD.php';

$id_direccion_restaurante = isset($_GET['id_direccion_restaurante']) ? $_GET['id_direccion_restaurante'] : '';

if (!$id_direccion_restaurante) {
    die('ID de dirección de restaurante no proporcionado.');
}

$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();

try {
    $query = "CALL public.eliminar_direccion_restaurante(:id_direccion_restaurante)";
    $stmt = $conexion->prepare($query);
    $stmt->bindParam(':id_direccion_restaurante', $id_direccion_restaurante, PDO::PARAM_INT);
    $stmt->execute();

    header('Location: ../../Vistas/VerDireccionDeRestaurante.php?id_restaurante=' . $id_direccion_restaurante);
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}