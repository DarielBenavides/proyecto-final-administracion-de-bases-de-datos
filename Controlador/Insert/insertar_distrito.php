<?php
require '../../Controlador/ConexionBD.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_distrito = $_POST['id_distrito'];
    $nombre_distrito = $_POST['nombre_distrito'];
    $id_canton = $_POST['id_canton'];
    $id_provincia = $_POST['id_provincia'];
    $id_pais = $_POST['id_pais'];
    $descripcion = $_POST['descripcion'];

    $ConexionBD = new ConexionBD();
    $conexion = $ConexionBD->ObtenerConexion();

    try {
        $query = "CALL public.insertar_distrito(:id_distrito, :nombre_distrito, :id_canton, :id_provincia, :id_pais, :descripcion)";
        $stmt = $conexion->prepare($query);
        $stmt->bindParam(':id_distrito', $id_distrito, PDO::PARAM_INT);
        $stmt->bindParam(':nombre_distrito', $nombre_distrito, PDO::PARAM_STR);
        $stmt->bindParam(':id_canton', $id_canton, PDO::PARAM_INT);
        $stmt->bindParam(':id_provincia', $id_provincia, PDO::PARAM_INT);
        $stmt->bindParam(':id_pais', $id_pais, PDO::PARAM_INT);
        $stmt->bindParam(':descripcion', $descripcion, PDO::PARAM_STR);
        $stmt->execute();

        header('Location: ../../Vistas/VerDistritos.php');
        exit;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>