<?php
require '../../Controlador/ConexionBD.php';

$id_pedido_cupon = isset($_GET['id_pedido_cupon']) ? $_GET['id_pedido_cupon'] : '';

if (!$id_pedido_cupon) {
    die('ID de pedido cupón no proporcionado.');
}

$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();

try {
    $query = "CALL public.eliminar_pedido_cupon(:id_pedido_cupon)";
    $stmt = $conexion->prepare($query);
    $stmt->bindParam(':id_pedido_cupon', $id_pedido_cupon, PDO::PARAM_INT);
    $stmt->execute();

    header('Location: ../../Vistas/VerPedidoCupon.php');
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
