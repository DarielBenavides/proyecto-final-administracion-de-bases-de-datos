<?php
// obtener_provincias.php

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_pais'])) {
    $id_pais = $_POST['id_pais'];
    
    include_once("../../Controlador/ConexionBD.php");
    $miConexion = new ConexionBD();
    $conexion = $miConexion->ObtenerConexion();

    $stmt = $conexion->prepare("SELECT id_provincia, nombre_provincia FROM Public.provincias WHERE id_pais = ?");
    $stmt->execute([$id_pais]);
    $provincias = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($provincias);
} else {
    // Manejar el caso donde no se recibe id_pais correctamente
    echo json_encode(array('error' => 'No se recibió el país correctamente'));
}

