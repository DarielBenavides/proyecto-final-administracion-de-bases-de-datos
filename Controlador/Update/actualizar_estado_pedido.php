<?php
require '../../Controlador/ConexionBD.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_pedido_cliente = $_POST['id_pedido_cliente'];
    $estado = $_POST['estado'];
    $descripcion = $_POST['descripcion'];

    $ConexionBD = new ConexionBD();
    $conexion = $ConexionBD->ObtenerConexion();

    try {
        $query = "CALL public.actualizar_estado_pedido_cliente(:id_pedido_cliente, :estado, :descripcion)";
        $stmt = $conexion->prepare($query);
        $stmt->bindParam(':id_pedido_cliente', $id_pedido_cliente, PDO::PARAM_INT);
        $stmt->bindParam(':estado', $estado, PDO::PARAM_STR);
        $stmt->bindParam(':descripcion', $descripcion, PDO::PARAM_STR);
        $stmt->execute();

        header('Location: ../../Vistas/VerEstadoPedidoCliente.php');
        exit;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
