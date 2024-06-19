<?php
function verificar_usuario_y_obtener_rol($usuario, $contrasena, $conexion)
{
    $stmt = $conexion->prepare("SELECT * FROM verificar_usuario_y_obtener_rol(:usuario, :contrasena)");
    $stmt->bindParam(':usuario', $usuario);
    $stmt->bindParam(':contrasena', $contrasena);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
