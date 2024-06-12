<?php
require '../../Controlador/ConexionBD.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $fecha_pedido = $_POST['fecha_pedido'];
    $fecha_entrega = $_POST['fecha_entrega'];
    $importe_total = $_POST['importe_total'];

    $ConexionBD = new ConexionBD();
    $conexion = $ConexionBD->ObtenerConexion();

    try {
        $query = "CALL public.insertar_pedido(:fecha_pedido, :fecha_entrega, :importe_total)";
        $stmt = $conexion->prepare($query);
        $stmt->bindParam(':fecha_pedido', $fecha_pedido, PDO::PARAM_STR);
        $stmt->bindParam(':fecha_entrega', $fecha_entrega, PDO::PARAM_STR);
        $stmt->bindParam(':importe_total', $importe_total, PDO::PARAM_STR);
        $stmt->execute();

        header('Location: ../../Vistas/VerPedidos.php');
        
        exit;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>