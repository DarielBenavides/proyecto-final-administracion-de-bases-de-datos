<?php
require '../../Controlador/ConexionBD.php';;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_barrio = $_POST['id_barrio'];
    $nombre_barrio = $_POST['nombre_barrio'];
    $id_provincia = $_POST['id_provincia'];
    $id_distrito = $_POST['id_distrito'];
    $id_canton = $_POST['id_canton'];
    $id_pais = isset($_POST['id_pais']) ? $_POST['id_pais'] : NULL;
    $descripcion = $_POST['descripcion'];

    $ConexionBD = new ConexionBD();
    $conexion = $ConexionBD->ObtenerConexion();

    try {
        $query = "CALL public.insertar_barrio(:id_barrio, :nombre_barrio, :id_distrito, :id_provincia, :id_canton,  :id_pais, :descripcion)";
        $stmt = $conexion->prepare($query);
        $stmt->bindParam(':id_barrio', $id_barrio, PDO::PARAM_INT);
        $stmt->bindParam(':nombre_barrio', $nombre_barrio, PDO::PARAM_STR);
        $stmt->bindParam(':id_provincia', $id_provincia, PDO::PARAM_INT);
        $stmt->bindParam(':id_distrito', $id_distrito, PDO::PARAM_INT);
        $stmt->bindParam(':id_canton', $id_canton, PDO::PARAM_INT);
        $stmt->bindParam(':id_pais', $id_pais, PDO::PARAM_INT); 
        $stmt->bindParam(':descripcion', $descripcion, PDO::PARAM_STR);
        $stmt->execute();

        header('Location: ../../Vistas/VerBarrios.php');
        exit;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>