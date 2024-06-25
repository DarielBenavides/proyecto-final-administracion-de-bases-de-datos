<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit();
}

include_once ("../Controlador/ConexionBD.php");
$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();

$cedula = $_SESSION['usuario_id'];

// Consulta para obtener los pedidos del cliente que ya han vencido
$stmtPedidosVencidos = $conexion->prepare("
    SELECT * FROM vista_pedidos_completa 
    WHERE cedula = :cedula 
    AND fecha_entrega <= NOW()
    ORDER BY fecha_entrega DESC
");
$stmtPedidosVencidos->bindParam(':cedula', $cedula);
$stmtPedidosVencidos->execute();
$pedidosVencidos = $stmtPedidosVencidos->fetchAll(PDO::FETCH_ASSOC);

// Consulta para obtener los pedidos del cliente que están a 15 minutos de vencer
$stmtPedidosProximos = $conexion->prepare("
    SELECT * FROM vista_pedidos_completa 
    WHERE cedula = :cedula 
    AND fecha_entrega BETWEEN NOW() AND (NOW() + INTERVAL '15 MINUTE') AND estado_pedido_cliente = 'RUTA'
");
$stmtPedidosProximos->bindParam(':cedula', $cedula);
$stmtPedidosProximos->execute();
$pedidosProximos = $stmtPedidosProximos->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode([
    'vencidos' => $pedidosVencidos,
    'proximos' => $pedidosProximos
]);