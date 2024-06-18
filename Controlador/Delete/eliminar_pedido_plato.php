<?php
require '../../Controlador/ConexionBD.php';

$id_pedido_plato = isset($_GET['id_pedido_plato']) ? $_GET['id_pedido_plato'] : '';

if (!$id_pedido_plato) {
    die('ID de pedido plato no proporcionado.');
}

$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();

try {
    $query = "CALL public.eliminar_pedido_plato(:id_pedido_plato)";
    $stmt = $conexion->prepare($query);
    $stmt->bindParam(':id_pedido_plato', $id_pedido_plato, PDO::PARAM_INT);
    $stmt->execute();

    header('Location: ../../Vistas/VerPedidoPlato.php');
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
