<?php
require '../../Controlador/ConexionBD.php';

$id_cupon = isset($_GET['id_cupon']) ? $_GET['id_cupon'] : '';

if (!$id_cupon) {
    die('ID de cupón no proporcionado.');
}

$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();

try {
    $query = "CALL public.eliminar_cupon(:id_cupon)";
    $stmt = $conexion->prepare($query);
    $stmt->bindParam(':id_cupon', $id_cupon, PDO::PARAM_INT);
    $stmt->execute();

    header('Location: ../../Vistas/VerCupones.php');
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}