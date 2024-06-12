<?php
require '../../Controlador/ConexionBD.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_rol = $_POST['id_rol'];
    $rol = $_POST['rol'];

    $ConexionBD = new ConexionBD();
    $conexion = $ConexionBD->ObtenerConexion();

    try {
        $query = "CALL public.insertar_roles(:id_rol, :rol)";
        $stmt = $conexion->prepare($query);
        $stmt->bindParam(':id_rol', $id_rol, PDO::PARAM_INT);
        $stmt->bindParam(':rol', $rol, PDO::PARAM_STR);
        $stmt->execute();

        echo json_encode(['message' => 'Rol creado correctamente.']);
    } catch (PDOException $e) {
        echo json_encode(['error' => 'Error: ' . $e->getMessage()]);
    }
}
?>