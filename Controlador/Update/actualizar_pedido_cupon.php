<?php
require '../../Controlador/ConexionBD.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_pedido_cupon = $_POST['id_pedido_cupon'];
    $descripcion = $_POST['descripcion'];

    $ConexionBD = new ConexionBD();
    $conexion = $ConexionBD->ObtenerConexion();

    try {
        $query = "CALL public.actualizar_pedido_cupon(:id_pedido_cupon, :descripcion)";
        $stmt = $conexion->prepare($query);
        $stmt->bindParam(':id_pedido_cupon', $id_pedido_cupon, PDO::PARAM_INT);
        $stmt->bindParam(':descripcion', $descripcion, PDO::PARAM_STR);
        $stmt->execute();

        header('Location: ../../Vistas/VerPedidoCupon.php');
        exit;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
