<?php
include_once("../ConexionBD.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_restaurante = $_POST['id_restaurante'] ?? null;
    $id_provincia = $_POST['id_provincia'] ?? null;
    $id_canton = $_POST['id_canton'] ?? null;
    $id_distrito = $_POST['id_distrito'] ?? null;
    $id_barrio = $_POST['id_barrio'] ?? null;
    $id_pais = $_POST['id_pais'] ?? null;
 

    if ($id_provincia && $id_canton && $id_distrito && $id_barrio && $id_pais && $id_restaurante) {
        $miConexion = new ConexionBD();
        try {
            $conexion = $miConexion->ObtenerConexion();
            $query = "INSERT INTO direccion_restaurante (id_restaurante, id_provincia, id_canton, id_distrito, id_barrio, id_pais ) VALUES (:id_restaurante, :id_provincia, :id_canton, :id_distrito, :id_barrio, :id_pais )";
            $stmt = $conexion->prepare($query);
            $stmt->bindParam(':id_restaurante', $id_restaurante, PDO::PARAM_INT);
            $stmt->bindParam(':id_provincia', $id_provincia, PDO::PARAM_INT);
            $stmt->bindParam(':id_canton', $id_canton, PDO::PARAM_INT);
            $stmt->bindParam(':id_distrito', $id_distrito, PDO::PARAM_INT);
            $stmt->bindParam(':id_barrio', $id_barrio, PDO::PARAM_INT);
            $stmt->bindParam(':id_pais', $id_pais, PDO::PARAM_INT);
           
            $stmt->execute();

            header('Location: ../Vistas/VerDireccionesRestaurante.php');
            exit;
        } catch (PDOException $e) {
            echo "Error al insertar la dirección: " . $e->getMessage();
        }
    } else {
        echo "Todos los campos son obligatorios.";
    }
} else {
    echo "Método de solicitud no permitido.";
}
?>