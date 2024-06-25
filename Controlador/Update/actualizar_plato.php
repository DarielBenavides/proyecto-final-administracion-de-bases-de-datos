<?php
require '../../Controlador/ConexionBD.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_plato = $_POST['id_plato'];
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $comision = $_POST['comision'];
    $id_restaurante = $_POST['id_restaurante'];
    $ConexionBD = new ConexionBD();
    $conexion = $ConexionBD->ObtenerConexion();

    try {
        $query = "CALL public.actualizar_plato(:id_plato, :nombre, :descripcion, :precio, :comision)";
        $stmt = $conexion->prepare($query);
        $stmt->bindParam(':id_plato', $id_plato, PDO::PARAM_INT);
        $stmt->bindParam(':nombre', $nombre, PDO::PARAM_STR);
        $stmt->bindParam(':descripcion', $descripcion, PDO::PARAM_STR);
        $stmt->bindParam(':precio', $precio, PDO::PARAM_STR);
        $stmt->bindParam(':comision', $comision, PDO::PARAM_STR);
        $stmt->execute();

        header('Location: ../../Vistas/VerPlatos.php?id_restaurante= ' . $id_restaurante);
        exit;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}