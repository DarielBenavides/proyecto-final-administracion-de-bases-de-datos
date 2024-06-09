<?php
require '../../Controlador/ConexionBD.php';

$cedula = isset($_GET['id_correo_electronico']) ? $_GET['id_correo_electronico'] : '';

if (!$cedula) {
    die('Id no proporcionado.');
}

$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();

try {
    $query = "CALL public.eliminar_correo_electronico(:id_correo_electronico)";
    $stmt = $conexion->prepare($query);
    $stmt->bindParam(':id_correo_electronico', $cedula, PDO::PARAM_INT);
    $stmt->execute();

    header('Location: ../../Vistas/VerCorreoDeClientes.php');
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}