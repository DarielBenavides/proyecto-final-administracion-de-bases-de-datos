<?php
require '../../Controlador/ConexionBD.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_pedido_cupon = $_POST['id_pedido_cupon'];
    $id_cupon = $_POST['id_cupon'];
    $id_pedido = $_POST['id_pedido'];
    $descripcion = $_POST['descripcion'];

    $ConexionBD = new ConexionBD();
    $conexion = $ConexionBD->ObtenerConexion();

    try {
        $query = "CALL public.insertar_pedido_cupon(:id_pedido_cupon, :id_cupon, :id_pedido, :descripcion)";
        $stmt = $conexion->prepare($query);
        $stmt->bindParam(':id_pedido_cupon', $id_pedido_cupon, PDO::PARAM_INT);
        $stmt->bindParam(':id_cupon', $id_cupon, PDO::PARAM_STR);
        $stmt->bindParam(':id_pedido', $id_pedido, PDO::PARAM_INT);
        $stmt->bindParam(':descripcion', $descripcion, PDO::PARAM_STR);
        $stmt->execute();

        header('Location: ../../Vistas/VerPedidoCupon.php');
        exit;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>