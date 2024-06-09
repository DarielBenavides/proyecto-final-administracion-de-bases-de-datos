<?php
require '../../Controlador/ConexionBD.php';

$id_tipo = isset($_GET['id_tipo']) ? $_GET['id_tipo'] : '';

if (!$id_tipo) {
    die('ID de tipo de correo electrónico no proporcionado.');
}

$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();

try {
    $query = "CALL public.eliminar_tipos_correo_electronico(:id_tipo)";
    $stmt = $conexion->prepare($query);
    $stmt->bindParam(':id_tipo', $id_tipo, PDO::PARAM_INT);
    $stmt->execute();

    header('Location: ../../Vistas/VerTiposCorreosElectronicos.php');
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}