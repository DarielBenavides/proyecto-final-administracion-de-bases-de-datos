<?php
require '../../Controlador/ConexionBD.php';

$id_direccion_cliente = isset($_GET['id_direccion_cliente']) ? $_GET['id_direccion_cliente'] : '';
$cedula = isset($_GET['cedula']) ? $_GET['cedula'] : '';
if (!$id_direccion_cliente) {
    die('ID de dirección de cliente no proporcionado.');
}

$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();

try {
    $query = "CALL public.eliminar_direccion_cliente(:id_direccion_cliente)";
    $stmt = $conexion->prepare($query);
    $stmt->bindParam(':id_direccion_cliente', $id_direccion_cliente, PDO::PARAM_INT);
    $stmt->execute();

    header('Location: ../../Vistas/VerDireccionesDeClientes.php?cedula=' . $cedula);
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}