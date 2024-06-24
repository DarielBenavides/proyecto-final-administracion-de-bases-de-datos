<?php
// obtener_distritos.php

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_canton'])) {
    $id_canton = $_POST['id_canton'];
    
    include_once("../../Controlador/ConexionBD.php");
    $miConexion = new ConexionBD();
    $conexion = $miConexion->ObtenerConexion();

    $stmt = $conexion->prepare("SELECT id_distrito, nombre_distrito FROM distritos WHERE id_canton = ?");
    $stmt->execute([$id_canton]);
    $distritos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($distritos);
} else {
    // Manejar el caso donde no se recibe id_canton correctamente
    echo json_encode(array('error' => 'No se recibió el cantón correctamente'));
}
?>