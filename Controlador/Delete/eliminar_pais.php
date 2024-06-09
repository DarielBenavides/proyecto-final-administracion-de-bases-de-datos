<?php
require '../../Controlador/ConexionBD.php';

$id_pais = isset($_GET['id_pais']) ? $_GET['id_pais'] : '';

if (!$id_pais) {
    die('ID de país no proporcionado.');
}

$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();

try {
    $query = "CALL public.eliminar_pais(:id_pais)";
    $stmt = $conexion->prepare($query);
    $stmt->bindParam(':id_pais', $id_pais, PDO::PARAM_INT);
    $stmt->execute();

    header('Location: ../../Vistas/VerPaises.php');
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}