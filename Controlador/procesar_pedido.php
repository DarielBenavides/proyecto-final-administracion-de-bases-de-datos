<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit();
}

include_once("../Controlador/ConexionBD.php");
$miConexion = new ConexionBD();
$conexion = $miConexion->ObtenerConexion();

function generarIdUnico($conexion, $tabla, $columna) {
    do {
        $id = rand(1, 1000000); // Genera un ID aleatorio entre 1 y 1,000,000
        $stmt = $conexion->prepare("SELECT COUNT(*) FROM $tabla WHERE $columna = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $count = $stmt->fetchColumn();
    } while ($count > 0);
    return $id;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cedula = $_POST['cedula'];
    $restaurante = $_POST['restaurante'];
    $categoria = $_POST['categoria'];
    $plato = $_POST['plato'];
    $unidades = $_POST['unidades'];
    $cupon = isset($_POST['cupon']) ? $_POST['cupon'] : null;
    if ($cupon != null) {
        $stmtDescripcionCupon =  $conexion->prepare("SELECT descripcion FROM cupon WHERE id_cupon = :cupon");
        $stmtDescripcionCupon->bindParam('::cupon', $cupon);
        $stmtDescripcionCupon->execute();
    }
   
    // Obtener el precio del plato
    $stmtPrecio = $conexion->prepare("SELECT precio FROM plato WHERE id_plato = :plato");
    $stmtPrecio->bindParam(':plato', $plato);
    $stmtPrecio->execute();
    $precio = $stmtPrecio->fetchColumn();
    $importe_total = 0;

    $timezone = 'America/Costa_Rica';
    
    date_default_timezone_set($timezone);
    
    // Obtener las fechas
    $fecha_pedido = date('Y-m-d H:i:s');
    $fecha_entrega = date('Y-m-d H:i:s', strtotime('+45 minutes'));

    try {
        // Iniciar transacción
        $conexion->beginTransaction();

        // Generar IDs únicos
        $id_pedido_plato = generarIdUnico($conexion, 'pedido_plato', 'id_pedido_plato');
        $id_pedido_cupon = generarIdUnico($conexion, 'pedido_cupon', 'id_pedido_cupon');
        $id_estado_pedido = generarIdUnico($conexion, 'estado_pedido_cliente', 'id_pedido_cliente');

        // Insertar el pedido en la base de datos
        $stmtPedido = $conexion->prepare("CALL insertar_pedido(:fecha_pedido, :fecha_entrega, :importe_total)");
        $stmtPedido->bindParam(':fecha_pedido', $fecha_pedido);
        $stmtPedido->bindParam(':fecha_entrega', $fecha_entrega);
        $stmtPedido->bindParam(':importe_total', $importe_total);
        $stmtPedido->execute();

        // Obtener el id del pedido recién insertado
        $stmtLastId = $conexion->query("SELECT LASTVAL()");
        $id_pedido = $stmtLastId->fetchColumn();

        // Insertar en pedido_plato
        $stmtPedidoPlato = $conexion->prepare("CALL insertar_pedido_plato(:id_pedido_plato, :id_pedido, :id_plato, :unidades, :precio_unidad)");
        $stmtPedidoPlato->bindParam(':id_pedido_plato', $id_pedido_plato);
        $stmtPedidoPlato->bindParam(':id_pedido', $id_pedido);
        $stmtPedidoPlato->bindParam(':id_plato', $plato);
        $stmtPedidoPlato->bindParam(':unidades', $unidades);
        $stmtPedidoPlato->bindParam(':precio_unidad', $precio);
        $stmtPedidoPlato->execute();

        // Si se ingresó un cupón, insertar en pedido_cupon
        if (!empty($cupon)) {
            $stmtPedidoCupon = $conexion->prepare("CALL insertar_pedido_cupon(:id_pedido_cupon, :id_cupon, :id_pedido, :descripcion)");
            $stmtPedidoCupon->bindParam(':id_pedido_cupon', $id_pedido_cupon);
            $stmtPedidoCupon->bindParam(':id_cupon', $cupon);
            $stmtPedidoCupon->bindParam(':id_pedido', $id_pedido);
            $stmtPedidoCupon->bindParam(':descripcion', $descripcion_cupon);
            $stmtPedidoCupon->execute();
        }

        // Insertar el estado del pedido del cliente
        $estado = "En proceso";
        $descripcion_estado = "Pedido recibido y en proceso";
        $stmtEstadoPedido = $conexion->prepare("CALL insertar_estado_pedido_cliente(:id_estado_pedido, :cedula, :id_pedido, :estado, :descripcion)");
        $stmtEstadoPedido->bindParam(':id_estado_pedido', $id_estado_pedido);
        $stmtEstadoPedido->bindParam(':cedula', $cedula);
        $stmtEstadoPedido->bindParam(':id_pedido', $id_pedido);
        $stmtEstadoPedido->bindParam(':estado', $estado);
        $stmtEstadoPedido->bindParam(':descripcion', $descripcion_estado);
        $stmtEstadoPedido->execute();

        // Confirmar transacción
        $conexion->commit();

        $_SESSION['success'] = "Pedido realizado con éxito.";
        header('Location: ../Vistas/hacer_pedido.php');
        exit();

    } catch (Exception $e) {
        // Revertir transacción
        $conexion->rollBack();
        
        $_SESSION['error'] = "Error al realizar el pedido: " . $e->getMessage();
        header('Location: ../Vistas/hacer_pedido.php');
        exit();
    }
} else {
    header('Location: hacer_pedido.php');
    exit();
}
?>
