<?php
require '../../Controlador/ConexionBD.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_canton = $_POST['id_canton'];
    $nombre_canton = $_POST['nombre_canton'];
    $id_provincia = $_POST['id_provincia'];
    $id_pais = isset($_POST['id_pais']) ? $_POST['id_pais'] : NULL;
    $descripcion = $_POST['descripcion'];

    $ConexionBD = new ConexionBD();
    $conexion = $ConexionBD->ObtenerConexion();

    try {
        $query = "CALL public.insertar_cantones(:id_canton, :nombre_canton, :id_provincia, :id_pais, :descripcion)";
        $stmt = $conexion->prepare($query);
        $stmt->bindParam(':id_canton', $id_canton, PDO::PARAM_INT);
        $stmt->bindParam(':nombre_canton', $nombre_canton,PDO::PARAM_STR);
        $stmt->bindParam(':id_provincia', $id_provincia, PDO::PARAM_INT);
        $stmt->bindParam(':id_pais', $id_pais, PDO::PARAM_INT); 
        $stmt->bindParam(':descripcion', $descripcion, PDO::PARAM_STR);
        $stmt->execute();

        header('Location: ../../Vistas/VerCantones.php');
        exit;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>