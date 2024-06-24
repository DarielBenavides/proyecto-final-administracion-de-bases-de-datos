<?php
require '../../Controlador/ConexionBD.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_pedido_cliente = $_POST['id_pedido'];
    $estado = $_POST['estado'];

    $miConexion = new ConexionBD();
    $conexion = $miConexion->ObtenerConexion();

    try {
        $query = "CALL public.actualizar_estado(:id_pedido, :estado)";
        $stmt = $conexion->prepare($query);
        $stmt->bindParam(':id_pedido', $id_pedido_cliente, PDO::PARAM_INT);
        $stmt->bindParam(':estado', $estado, PDO::PARAM_STR);
        $stmt->execute();

        header('Location: ../../Vistas/administrar_repartidor.php');
        exit;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
