<?php
require '../../Controlador/ConexionBD.php';

$id_tipo_telefono = isset($_GET['id_tipo_telefono']) ? $_GET['id_tipo_telefono'] : '';

if (!$id_tipo_telefono) {
    die('ID de tipo de teléfono no proporcionado.');
}

$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();

try {
    $query = "CALL public.eliminar_tipos_telefono(:id_tipo_telefono)";
    $stmt = $conexion->prepare($query);
    $stmt->bindParam(':id_tipo_telefono', $id_tipo_telefono, PDO::PARAM_INT);
    $stmt->execute();

    header('Location: ../../Vistas/VerTiposTelefono.php');
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
