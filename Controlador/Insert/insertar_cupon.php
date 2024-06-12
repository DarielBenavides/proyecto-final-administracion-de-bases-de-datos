<?php
require '../../Controlador/ConexionBD.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_cupon = $_POST['id_cupon'];
    $fecha_caducidad = $_POST['fecha_caducidad'];
    $porcentaje_descuento = $_POST['porcentaje_descuento'];
    $descripcion = $_POST['descripcion'];

    $ConexionBD = new ConexionBD();
    $conexion = $ConexionBD->ObtenerConexion();

    try {
        $query = "CALL public.insertar_cupon(:id_cupon, :fecha_caducidad, :porcentaje_descuento, :descripcion)";
        $stmt = $conexion->prepare($query);
        $stmt->bindParam(':id_cupon', $id_cupon, PDO::PARAM_STR);
        $stmt->bindParam(':fecha_caducidad', $fecha_caducidad, PDO::PARAM_STR);
        $stmt->bindParam(':porcentaje_descuento', $porcentaje_descuento, PDO::PARAM_STR);
        $stmt->bindParam(':descripcion', $descripcion, PDO::PARAM_STR);
        $stmt->execute();

        header('Location: ../../Vistas/VerCupones.php');
      
        exit;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>