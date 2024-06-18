<?php
require '../../Controlador/ConexionBD.php';

$id_pedido_cliente = isset($_GET['id_pedido_cliente']) ? $_GET['id_pedido_cliente'] : '';

if (!$id_pedido_cliente) {
    die('ID de pedido cliente no proporcionado.');
}

$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();

try {
    $query = "CALL public.eliminar_estado_pedido_cliente(:id_pedido_cliente)"; //No existe un PA para esto
    $stmt = $conexion->prepare($query);
    $stmt->bindParam(':id_pedido_cliente', $id_pedido_cliente, PDO::PARAM_INT);
    $stmt->execute();

    header('Location: ../../Vistas/VerEstadoPedidoCliente.php');
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
