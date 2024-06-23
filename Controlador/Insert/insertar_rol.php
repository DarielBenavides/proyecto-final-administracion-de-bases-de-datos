<?php
require '../../Controlador/ConexionBD.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        
    $rol = $_POST['rol'];
    
    $id_rol = 0;
    switch ($rol) {
        case "cliente":
            $id_rol = 1;
            break;
        case "repartidor":
            $id_rol = 2;
            break;
        case "distribuidor":
            $id_rol = 3;
            break;
        case "administrador":
            $id_rol = 4;
            break;
        default:
            header("Location: index.php");
            break;
    }    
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