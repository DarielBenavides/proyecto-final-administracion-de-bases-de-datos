<?php
require '../../Controlador/ConexionBD.php';

$id_telefono = isset($_GET['id_telefono']) ? $_GET['id_telefono'] : '';
$cedula = isset($_GET['cedula']) ? $_GET['cedula'] : '';
if (!$id_telefono) {
    die('ID de teléfono no proporcionado.');
}

$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();

try {
    $query = "CALL public.eliminar_telefonos(:id_telefono)";
    $stmt = $conexion->prepare($query);
    $stmt->bindParam(':id_telefono', $id_telefono, PDO::PARAM_INT);
    $stmt->execute();

    header('Location: ../../Vistas/VerTelefonos.php?cedula=' . $cedula);
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}