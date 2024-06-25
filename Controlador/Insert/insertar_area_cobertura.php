<?php
require '../../Controlador/ConexionBD.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_area_cobertura = $_POST['id_area_cobertura'];
    $id_restaurante = $_POST['id_restaurante'];
    $id_provincia = $_POST['id_provincia'];
    $id_canton = $_POST['id_canton'];
    $id_distrito = $_POST['id_distrito'];
    $id_pais = $_POST['id_pais'];

    $ConexionBD = new ConexionBD();
    $conexion = $ConexionBD->ObtenerConexion();

    try {
        $query = "CALL public.insertar_area_cobertura_restaurante(:id_area_cobertura,:id_restaurante, :id_provincia, :id_canton, :id_distrito, :id_pais)";
        $stmt = $conexion->prepare($query);

        $stmt->bindParam(':id_area_cobertura', $id_area_cobertura, PDO::PARAM_INT);
        $stmt->bindParam(':id_restaurante', $id_restaurante, PDO::PARAM_INT);
        $stmt->bindParam(':id_provincia', $id_provincia, PDO::PARAM_INT);
        $stmt->bindParam(':id_canton', $id_canton, PDO::PARAM_INT);
        $stmt->bindParam(':id_distrito', $id_distrito, PDO::PARAM_INT);
        $stmt->bindParam(':id_pais', $id_pais, PDO::PARAM_INT);
        $stmt->execute();

        header('Location: ../../Vistas/VerAreaCobertura.php?id_resturante=' . $id_restaurante);
        exit;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

?>