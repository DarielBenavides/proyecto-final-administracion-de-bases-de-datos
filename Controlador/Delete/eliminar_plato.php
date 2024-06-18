<?php
require '../../Controlador/ConexionBD.php';

$id_plato = isset($_GET['id_plato']) ? $_GET['id_plato'] : '';

if (!$id_plato) {
    die('ID de plato no proporcionado.');
}

$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();

try {
    $query = "CALL public.eliminar_plato(:id_plato)";
    $stmt = $conexion->prepare($query);
    $stmt->bindParam(':id_plato', $id_plato, PDO::PARAM_INT);
    $stmt->execute();

    header('Location: ../../Vistas/VerPlatos.php');
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
