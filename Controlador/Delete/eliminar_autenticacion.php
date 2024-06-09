<?php
require '../../Controlador/ConexionBD.php';

$usuario = isset($_GET['usuario']) ? $_GET['usuario'] : '';

if (!$usuario) {
    die('Usuario no proporcionado.');
}

$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();

try {
    $query = "CALL public.eliminar_autenticacion(:usuario)";
    $stmt = $conexion->prepare($query);
    $stmt->bindParam(':usuario', $usuario, PDO::PARAM_STR);
    $stmt->execute();

    header('Location: ../../Vistas/VerAutenticacion.php');
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
