<?php
require '../../Controlador/ConexionBD.php';

$id_pedido = isset($_GET['id_pedido']) ? $_GET['id_pedido'] : '';

if (!$id_pedido) {
    die('ID de pedido no proporcionado.');
}

$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();

try {
    $query = "CALL public.eliminar_pedido(:id_pedido)";
    $stmt = $conexion->prepare($query);
    $stmt->bindParam(':id_pedido', $id_pedido, PDO::PARAM_INT);
    $stmt->execute();

    header('Location: ../../Vistas/VerPedidos.php');
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
