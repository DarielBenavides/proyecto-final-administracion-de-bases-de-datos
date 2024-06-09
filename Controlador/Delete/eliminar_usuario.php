<?php
require '../../Controlador/ConexionBD.php';

$cedula = isset($_GET['cedula']) ? $_GET['cedula'] : '';

if (!$cedula) {
    die('Cédula no proporcionada.');
}

$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();

try {
    $query = "CALL public.eliminar_usuario(:cedula)";
    $stmt = $conexion->prepare($query);
    $stmt->bindParam(':cedula', $cedula, PDO::PARAM_INT);
    $stmt->execute();

    header('Location: ../../Vistas/VerUsuarios.php');
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
