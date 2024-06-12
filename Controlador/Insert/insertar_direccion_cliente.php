<?php
require '../../Controlador/ConexionBD.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {


 
    $id_provincia = $_POST['id_provincia'];
    $id_canton = $_POST['id_canton'];
    $id_distrito = $_POST['id_distrito'];
    $id_barrio = $_POST['id_barrio'];
    $id_pais = $_POST['id_pais'];
    $cedula = $_POST['cedula'];

    $ConexionBD = new ConexionBD();
    $conexion = $ConexionBD->ObtenerConexion();

    try {
        $query = "CALL public.insertar_direccion_cliente( :id_provincia, :id_canton, :id_distrito, :id_barrio, :id_pais,:cedula)";
        $stmt = $conexion->prepare($query);
     
        $stmt->bindParam(':id_provincia', $id_provincia, PDO::PARAM_INT);
        $stmt->bindParam(':id_canton', $id_canton, PDO::PARAM_INT);
        $stmt->bindParam(':id_distrito', $id_distrito, PDO::PARAM_INT);
        $stmt->bindParam(':id_barrio', $id_barrio, PDO::PARAM_INT);
        $stmt->bindParam(':id_pais', $id_pais, PDO::PARAM_INT);
        $stmt->bindParam(':cedula', $cedula, PDO::PARAM_STR);
       
        $stmt->execute();

        header('Location: ../../Vistas/VerDireccionesClientes.php');
        
        exit;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>