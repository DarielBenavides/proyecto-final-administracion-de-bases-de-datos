<?php
require '../../Controlador/ConexionBD.php';

$id_categoria = isset($_GET['id_categoria']) ? $_GET['id_categoria'] : '';

if (!$id_categoria) {
    die('ID de categoría no proporcionado.');
}

$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();

try {
    $query = "CALL public.eliminar_categoria(:id_categoria)";
    $stmt = $conexion->prepare($query);
    $stmt->bindParam(':id_categoria', $id_categoria, PDO::PARAM_INT);
    $stmt->execute();

    header('Location: ../../Vistas/VerCategorias.php');
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}