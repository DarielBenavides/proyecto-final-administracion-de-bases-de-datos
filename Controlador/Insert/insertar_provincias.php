<?php
require '../../Controlador/ConexionBD.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_provincia = $_POST['id_provincia'];
    $nombre_provincia = $_POST['nombre_provincia'];
    $id_pais = $_POST['id_pais'];
    $descripcion = $_POST['descripcion'];

    $ConexionBD = new ConexionBD();
    $conexion = $ConexionBD->ObtenerConexion();

    try {
        $query = "CALL public.insertar_provincia(:id_provincia, :nombre_provincia, :id_pais, :descripcion)";
        $stmt = $conexion->prepare($query);
        $stmt->bindParam(':id_provincia', $id_provincia, PDO::PARAM_INT);
        $stmt->bindParam(':nombre_provincia', $nombre_provincia, PDO::PARAM_STR);
        $stmt->bindParam(':id_pais', $id_pais, PDO::PARAM_INT);
        $stmt->bindParam(':descripcion', $descripcion, PDO::PARAM_STR);
        $stmt->execute();

        header('Location: ../../Vistas/VerProvincias.php');
      
        exit;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>