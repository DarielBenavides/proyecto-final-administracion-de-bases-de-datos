<?php
require '../../Controlador/ConexionBD.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_pedido_plato = $_POST['id_pedido_plato'];
    $unidades = $_POST['unidades'];
    $precio_unidad = $_POST['precio_unidad'];

    $ConexionBD = new ConexionBD();
    $conexion = $ConexionBD->ObtenerConexion();

    try {
        $query = "CALL public.actualizar_pedido_plato(:id_pedido_plato, :unidades, :precio_unidad)";
        $stmt = $conexion->prepare($query);
        $stmt->bindParam(':id_pedido_plato', $id_pedido_plato, PDO::PARAM_INT);
        $stmt->bindParam(':unidades', $unidades, PDO::PARAM_INT);
        $stmt->bindParam(':precio_unidad', $precio_unidad, PDO::PARAM_STR);
        $stmt->execute();

        header('Location: ../../Vistas/VerPedidoPlato.php');
        exit;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
