<?php
// obtener_cantones.php

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_provincia'])) {
    $id_provincia = $_POST['id_provincia'];
    
    include_once("../../Controlador/ConexionBD.php");
    $miConexion = new ConexionBD();
    $conexion = $miConexion->ObtenerConexion();

    $stmt = $conexion->prepare("SELECT id_canton, nombre_canton FROM cantones WHERE id_provincia = ?");
    $stmt->execute([$id_provincia]);
    $cantones = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($cantones);
} else {
    // Manejar el caso donde no se recibe id_provincia correctamente
    echo json_encode(array('error' => 'No se recibió la provincia correctamente'));
}
?>